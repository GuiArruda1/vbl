<?php
/**
 * Overview Sections — Hotel Microsite (Vila Baleira Porto Santo)
 * Secções de introdução, quartos, instalações e localização do hotel.
 *
 * @package Vila_Baleira
 */

$hotel_name = vbl_field( 'vbl_hotel_name', false, 'Porto Santo' );
$hotel_id   = get_the_ID();

// 1. Sobre o Hotel
$sobre_subtitle  = vbl_field( 'vbl_hhome_sobre_subtitle', false, 'SOBRE O HOTEL' );
$sobre_title     = vbl_field( 'vbl_hhome_sobre_title', false, 'SIT SED LOREM<br>IPSUM DOLOR' );
$sobre_desc      = vbl_field( 'vbl_hhome_sobre_desc', false, 'Mi lectus elit at adipiscing euismod gravida libero duis. Bibendum fusce imperdiet egestas amet nec. Sed ullamcorper eget euismod morbi ut egestas id proin posuere. In faucibus nec pellentesque interdum mauris sed tellus. Lorem ipsum dolor sit amet consectetur, lectus elit at adipiscing euismod gravida libero duis.' );
$sobre_btn_label = vbl_field( 'vbl_hhome_sobre_btn_label', false, 'CONHECER' );
$sobre_btn_url   = vbl_field( 'vbl_hhome_sobre_btn_url', false, '' );
if ( empty( $sobre_btn_url ) || in_array( trim( (string) $sobre_btn_url ), array( '#', '#o-hotel', '#quartos', '#the-hotel' ), true ) ) {
    $sobre_children = get_pages( array(
        'child_of'    => $hotel_id,
        'parent'      => $hotel_id,
        'post_status' => 'publish',
        'meta_key'    => '_wp_page_template',
        'meta_value'  => 'page-templates/page-hotel-sobre.php',
        'number'      => 1,
    ) );
    if ( ! empty( $sobre_children ) ) {
        $sobre_btn_url = get_permalink( $sobre_children[0]->ID );
    } else {
        $cur_lang = function_exists( 'pll_current_language' ) ? pll_current_language( 'slug' ) : '';
        $sobre_btn_url = trailingslashit( get_permalink( $hotel_id ) ) . ( 'en' === $cur_lang ? 'the-hotel/' : 'o-hotel/' );
    }
}
$sobre_img       = vbl_field( 'vbl_hhome_sobre_img', false, vbl_img( 'hoteis/porto-santo-520x400.jpg' ) );
if ( empty( $sobre_img ) ) {
    $sobre_img = vbl_img( 'hoteis/porto-santo-520x400.jpg' );
}

// 2. Frase Panorâmica
$frase_line_1 = vbl_field( 'vbl_hhome_frase_line_1', false, 'LOREM IPSUM DOLOR' );
$frase_line_2 = vbl_field( 'vbl_hhome_frase_line_2', false, 'ENIM VITAE TURPIS' );
$frase_line_3 = vbl_field( 'vbl_hhome_frase_line_3', false, 'LACUS EGET UT SIT.' );
$frase_bg     = vbl_field( 'vbl_hhome_frase_bg', false, vbl_img( 'hoteis/frase-ilhas-bg.jpg' ) );
if ( empty( $frase_bg ) ) {
    $frase_bg = vbl_img( 'hoteis/frase-ilhas-bg.jpg' );
}

// 3. Quartos & Suites — carregados automaticamente do CPT vbl_quarto associados a este Hotel
$rooms_slides = array();
$hotel_default_img = function_exists( 'vbl_get_hotel_fallback_image' ) 
    ? vbl_get_hotel_fallback_image( $hotel_id ) 
    : ( function_exists( 'vbl_img' ) ? vbl_img( 'hoteis/porto-santo-520x400.jpg' ) : '' );

$current_page_id  = get_the_ID();
$target_hotel_ids = array_values( array_unique( array_filter( array( $hotel_id, $current_page_id, ( isset( $post->post_parent ) ? $post->post_parent : 0 ) ) ) ) );
if ( $hotel_id && function_exists( 'pll_get_post_translations' ) ) {
    $translated_hotels = pll_get_post_translations( $hotel_id );
    if ( is_array( $translated_hotels ) ) {
        $target_hotel_ids = array_values( array_unique( array_merge( $target_hotel_ids, array_map( 'intval', array_values( $translated_hotels ) ) ) ) );
    }
}

$cpt_room_args = array(
    'post_type'        => 'vbl_quarto',
    'post_status'      => 'publish',
    'posts_per_page'   => -1,
    'suppress_filters' => false,
    'meta_query'       => array(
        'relation' => 'OR',
        array(
            'key'     => 'vbl_quarto_hotel',
            'value'   => $target_hotel_ids,
            'compare' => 'IN',
        ),
        array(
            'key'     => 'vbl_quarto_hotel',
            'value'   => array_map( 'strval', $target_hotel_ids ),
            'compare' => 'IN',
        ),
    ),
    'orderby'          => 'menu_order title',
    'order'            => 'ASC',
);

if ( function_exists( 'pll_current_language' ) ) {
    $current_lang = pll_current_language( 'slug' );
    if ( ! empty( $current_lang ) ) {
        $cpt_room_args['lang'] = $current_lang;
    }
}

$cpt_rooms = get_posts( $cpt_room_args );

if ( ! empty( $cpt_rooms ) ) {
    foreach ( $cpt_rooms as $r_post ) {
        $q_id       = $r_post->ID;
        $q_thumb_id = get_post_thumbnail_id( $q_id );
        $q_thumb    = '';
        if ( ! empty( $q_thumb_id ) && function_exists( 'wp_get_original_image_url' ) ) {
            $q_thumb = wp_get_original_image_url( $q_thumb_id );
        }
        if ( empty( $q_thumb ) ) {
            $q_thumb = get_the_post_thumbnail_url( $q_id, 'full' );
        }
        if ( empty( $q_thumb ) && function_exists( 'vbl_field' ) ) {
            $gal = vbl_field( 'vbl_quarto_galeria', $q_id );
            if ( ! empty( $gal) && is_array( $gal ) && ! empty( $gal[0]['image'] ) ) {
                $q_thumb = $gal[0]['image'];
                if ( ! empty( $gal[0]['image_id'] ) ) {
                    $q_thumb_id = (int) $gal[0]['image_id'];
                }
            }
        }
        if ( ! empty( $q_thumb ) && function_exists( 'vbl_get_highres_image_url' ) ) {
            $q_thumb = vbl_get_highres_image_url( $q_thumb, $q_thumb_id );
        }
        if ( empty( $q_thumb ) ) {
            $q_thumb = $hotel_default_img;
        }

        $desc = trim( wp_strip_all_tags( (string) get_the_excerpt( $q_id ) ) );
        $raw_content = trim( wp_strip_all_tags( (string) get_post_field( 'post_content', $q_id ) ) );
        if ( ( empty( $desc ) || ( mb_strlen( $desc ) < 25 && mb_strlen( $raw_content ) > mb_strlen( $desc ) ) ) && ! empty( $raw_content ) ) {
            $desc = wp_trim_words( $raw_content, 32, '…' );
        }
        if ( empty( $desc ) ) {
            $desc = 'Quartos amplos, com varanda privada e uma decoração descontraída em cores vivas e muita luz.';
        }

        $rooms_slides[] = array(
            'title'       => get_the_title( $q_id ),
            'subtitle'    => ( function_exists( 'vbl_field' ) ? vbl_field( 'vbl_quarto_categoria', $q_id, 'ROOMS & SUITES' ) : 'ROOMS & SUITES' ) ?: 'ROOMS & SUITES',
            'description' => wp_strip_all_tags( $desc ),
            'image'       => $q_thumb,
            'url'         => get_permalink( $q_id ),
        );
    }
}

// Fallbacks apenas se o hotel ainda não tiver nenhum quarto publicado no CPT
if ( empty( $rooms_slides ) ) {
    $rooms_slides = array(
        array(
            'title'       => 'TWIN DELUXE<br>VISTA MAR',
            'subtitle'    => 'ROOMS & SUITES',
            'description' => 'Quartos amplos, com varanda privada e uma decoração descontraída em cores vivas e muita luz.',
            'image'       => $hotel_default_img,
            'url'         => '#',
        ),
        array(
            'title'       => 'T2 VISTA PARCIAL<br>DO MAR',
            'subtitle'    => 'ROOMS & SUITES',
            'description' => 'Recentemente renovados, garantem o espaço e conforto ideal para famílias grandes. Dois quartos, kitchenette e sala de estar com varanda.',
            'image'       => function_exists( 'vbl_img' ) ? vbl_img( 'hoteis/suites-680x400.jpg' ) : $hotel_default_img,
            'url'         => '#',
        ),
        array(
            'title'       => 'TWIN CLÁSSICO<br>VISTA JARDIM',
            'subtitle'    => 'ROOMS & SUITES',
            'description' => 'Ambiente acolhedor e funcional, ideal para momentos de descanso com todo o conforto que necessita na sua estadia.',
            'image'       => function_exists( 'vbl_img' ) ? vbl_img( 'hoteis/funchal-680x400.jpg' ) : $hotel_default_img,
            'url'         => '#',
        ),
    );
}

$rooms_btn_label = vbl_field( 'vbl_hhome_rooms_btn_label', false, 'DESCOBRIR' );
$initial_room     = $rooms_slides[0];
$next_room_idx    = count( $rooms_slides ) > 1 ? 1 : 0;
$initial_next_room = $rooms_slides[$next_room_idx];

// 4. Instalações & Experiências
$exp_subtitle   = vbl_field( 'vbl_hhome_exp_subtitle', false, 'INSTALAÇÕES / EXPERIÊNCIAS' );
$exp_title      = vbl_field( 'vbl_hhome_exp_title', false, 'INTERDUM MI LIBERO<br>LOREM IPSUM SIT UT' );
$exp_desc       = vbl_field( 'vbl_hhome_exp_desc', false, 'Lacus eget parturient non ut semper donec nunc eget. Quis netus diam ullamcorper purus. Lorem ipsum dolor sit amet consectetur. Lacus eget parturient non ut semper donec nunc eget.' );
$exp_btn_label  = vbl_field( 'vbl_hhome_exp_btn_label', false, 'CONHECER' );
$exp_btn_url    = vbl_field( 'vbl_hhome_exp_btn_url', false, '#' );
$exp_img_1      = vbl_field( 'vbl_hhome_exp_img_1', false, vbl_img( 'hoteis/porto-santo-520x400.jpg' ) );
$exp_img_2      = vbl_field( 'vbl_hhome_exp_img_2', false, vbl_img( 'hoteis/suites-680x400.jpg' ) );
$exp_img_center = vbl_field( 'vbl_hhome_exp_img_center', false, vbl_img( 'hoteis/porto-santo-760x760.jpg' ) );
$exp_img_right  = vbl_field( 'vbl_hhome_exp_img_right', false, vbl_img( 'hoteis/village-680x400.jpg' ) );

if ( empty( $exp_img_1 ) ) {
    $exp_img_1 = vbl_img( 'hoteis/porto-santo-520x400.jpg' );
}
if ( empty( $exp_img_2 ) ) {
    $exp_img_2 = vbl_img( 'hoteis/suites-680x400.jpg' );
}
if ( empty( $exp_img_center ) ) {
    $exp_img_center = vbl_img( 'hoteis/porto-santo-760x760.jpg' );
}
if ( empty( $exp_img_right ) ) {
    $exp_img_right = vbl_img( 'hoteis/village-680x400.jpg' );
}
?>

<!-- ====== 1. O HOTEL (Introdução) ====== -->
<section id="o-hotel" class="w-full py-16 md:py-20 lg:py-24 bg-white text-black overflow-hidden">
  <div class="max-w-[1920px] mx-auto px-6 md:px-10 xl:px-[8.33%] grid grid-cols-1 md:grid-cols-[minmax(0,5fr)_minmax(0,7fr)] gap-10 md:gap-10 lg:gap-14 xl:gap-18 items-center">
    
    <!-- Coluna Esquerda: Texto -->
    <div class="min-w-0 w-full [container-type:inline-size] flex flex-col items-start gap-5 md:gap-6 lg:gap-7">
      <div class="w-full min-w-0 flex flex-col gap-2">
        <div class="flex items-center gap-3 md:gap-4">
          <div class="w-8 h-px bg-[var(--vbl-hotel-accent)] flex-shrink-0"></div>
          <span class="font-body text-[10px] xl:text-[11px] tracking-[1.5px] uppercase text-[var(--vbl-hotel-accent)] font-medium">
            <?php echo esc_html( $sobre_subtitle ); ?>
          </span>
        </div>
        <h2 class="font-display text-[clamp(22px,7.2cqi,52px)] leading-[1.1] uppercase text-[#0d5257] mt-2 w-full max-w-full break-words [text-wrap:balance]">
          <?php echo wp_kses_post( $sobre_title ); ?>
        </h2>
      </div>
      
      <!-- Conteúdo Indentado como no Design -->
      <div class="md:ml-4 lg:ml-8 xl:ml-12 flex flex-col items-start gap-5 md:gap-6 lg:gap-7 w-full max-w-full">
        <p class="font-body font-light text-[13px] md:text-[14px] lg:text-[15px] leading-[1.65] lg:leading-[1.7] text-[#333333] max-w-[460px]">
          <?php echo nl2br( esc_html( $sobre_desc ) ); ?>
        </p>
        
        <div class="pt-1 lg:pt-2">
          <a href="<?php echo esc_url( $sobre_btn_url ); ?>" class="vbl-btn-microsite">
            <span><?php echo esc_html( $sobre_btn_label ); ?></span>
            <svg viewBox="0 0 12 12" fill="none">
              <path d="M1 11L11 1H3.5M11 1V8.5" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </a>
        </div>
      </div>
    </div>
    
    <!-- Coluna Direita: Imagem -->
    <div class="min-w-0 relative flex justify-end">
      <div class="relative w-full aspect-[4/3] md:aspect-[4/4.6] lg:aspect-auto lg:h-[680px] xl:h-[720px] max-w-[800px]">
        <img src="<?php echo esc_url( $sobre_img ); ?>" alt="<?php echo esc_attr( strip_tags( $sobre_title ) ); ?>" loading="lazy" decoding="async" class="w-full h-full object-cover">
        
        <!-- Decoration: Starfish SVG Overlay -->
        <div class="absolute -bottom-10 -left-10 md:-bottom-14 md:-left-14 lg:-bottom-24 lg:-left-24 z-10 w-36 h-36 md:w-44 md:h-44 lg:w-64 lg:h-64 pointer-events-none text-[var(--vbl-hotel-accent)]">
          <?php vbl_render_tinted_svg( vbl_img( 'estrela.svg' ), 'block w-full h-full drop-shadow-sm', 'aspect-ratio: 253 / 280;' ); ?>
        </div>
      </div>
    </div>
    
  </div>
</section>

<!-- ====== 1.5. FRASE BANNER ====== -->
<section id="banner-frase" class="relative w-full py-24 lg:py-36 flex items-center justify-center overflow-hidden">
  <!-- Background Image -->
  <div class="absolute inset-0 w-full h-full">
    <img src="<?php echo esc_url( $frase_bg ); ?>" alt="Vila Baleira View" loading="lazy" decoding="async" class="w-full h-full object-cover">
    <div class="absolute inset-0 bg-black/10"></div>
  </div>
  
  <!-- Text Content -->
  <div class="relative z-10 max-w-[1920px] mx-auto px-6 xl:px-[8.33%] text-center">
    <h2 class="font-display text-[clamp(28px,4.2vw,64px)] text-white uppercase leading-[1.1] shadow-black/20 drop-shadow-md break-words [text-wrap:balance]">
      <?php if ( ! empty( $frase_line_1 ) ) : ?>
        <span class="block"><?php echo esc_html( $frase_line_1 ); ?></span>
      <?php endif; ?>
      <?php if ( ! empty( $frase_line_2 ) ) : ?>
        <span class="block italic"><?php echo esc_html( $frase_line_2 ); ?></span>
      <?php endif; ?>
      <?php if ( ! empty( $frase_line_3 ) ) : ?>
        <span class="block"><?php echo esc_html( $frase_line_3 ); ?></span>
      <?php endif; ?>
    </h2>
  </div>
</section>

<!-- ====== 2. ROOMS & SUITES PREVIEW ====== -->
<?php $has_multiple_rooms = is_array( $rooms_slides ) && count( $rooms_slides ) > 1; ?>
<section id="quartos" class="w-full py-20 lg:py-32 bg-white text-black overflow-hidden">
  <div class="max-w-[1426px] mx-auto px-4 sm:px-6 md:px-14 lg:px-16 relative">
    
    <?php if ( $has_multiple_rooms ) : ?>
    <!-- Tablet & Desktop Left Navigation Arrow (floating over left picture border, centered on horizontal midline) -->
    <button id="vblOverviewRoomsPrev" type="button" class="vbl-overview-rooms-prev hidden md:flex absolute left-14 lg:left-16 -translate-x-1/2 top-1/2 -translate-y-1/2 z-20 w-11 h-11 lg:w-16 lg:h-16 border border-[var(--vbl-hotel-accent)] text-[var(--vbl-hotel-accent)] bg-white/80 lg:bg-transparent items-center justify-center hover:bg-white hover:text-[var(--vbl-hotel-accent)] hover:border-[var(--vbl-hotel-accent)] transition-all duration-300 cursor-pointer shadow-sm" aria-label="Quarto Anterior">
      <svg class="w-5 h-5 lg:w-7 lg:h-7" viewBox="0 0 30 30" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
        <path d="M28 15H1M1 15L14 2M1 15L14 28" />
      </svg>
    </button>

    <!-- Tablet & Desktop Right Navigation Arrow (floating over preview picture border, on exact same horizontal midline) -->
    <button id="vblOverviewRoomsNext" type="button" class="vbl-overview-rooms-next hidden md:flex absolute right-14 lg:right-16 translate-x-1/2 top-1/2 -translate-y-1/2 z-20 w-11 h-11 lg:w-16 lg:h-16 border border-[var(--vbl-hotel-accent)] text-[var(--vbl-hotel-accent)] bg-white/80 lg:bg-transparent items-center justify-center hover:bg-white hover:text-[var(--vbl-hotel-accent)] hover:border-[var(--vbl-hotel-accent)] transition-all duration-300 cursor-pointer shadow-sm" aria-label="Próximo Quarto">
      <svg class="w-5 h-5 lg:w-7 lg:h-7" viewBox="0 0 30 30" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
        <path d="M1 15H28M28 15L15 2M28 15L15 28" />
      </svg>
    </button>
    <?php endif; ?>
    
    <div class="grid grid-cols-1 md:grid-cols-[minmax(0,1fr)_minmax(0,1fr)] gap-8 md:gap-10 lg:gap-14 items-center min-h-[460px] lg:min-h-[682px]">
      
      <!-- Left Side: Large Image -->
      <div class="min-w-0 relative w-full h-full flex items-center">
        <?php if ( $has_multiple_rooms ) : ?>
        <!-- Mobile Arrows (<768px only: centered directly over main room photo) -->
        <button type="button" class="vbl-overview-rooms-prev md:hidden absolute left-3 top-1/2 -translate-y-1/2 z-20 w-11 h-11 border border-[var(--vbl-hotel-accent)] text-[var(--vbl-hotel-accent)] bg-white/90 flex items-center justify-center transition-all duration-300 cursor-pointer shadow-sm" aria-label="Quarto Anterior">
          <svg class="w-5 h-5" viewBox="0 0 30 30" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
            <path d="M28 15H1M1 15L14 2M1 15L14 28" />
          </svg>
        </button>
        <button type="button" class="vbl-overview-rooms-next md:hidden absolute right-3 top-1/2 -translate-y-1/2 z-20 w-11 h-11 border border-[var(--vbl-hotel-accent)] text-[var(--vbl-hotel-accent)] bg-white/90 flex items-center justify-center transition-all duration-300 cursor-pointer shadow-sm" aria-label="Próximo Quarto">
          <svg class="w-5 h-5" viewBox="0 0 30 30" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
            <path d="M1 15H28M28 15L15 2M28 15L15 28" />
          </svg>
        </button>
        <?php endif; ?>
        <a id="vblOverviewRoomImgLink" href="<?php echo esc_url( $initial_room['url'] ); ?>" class="block w-full aspect-[4/4.2] md:aspect-[4/5] lg:aspect-auto lg:h-[682px] bg-gray-100 shadow-xl shadow-black/5 overflow-hidden group cursor-pointer" aria-label="Ver quarto">
          <img id="vblOverviewRoomImgMain" src="<?php echo esc_url( $initial_room['image'] ); ?>" alt="<?php echo esc_attr( strip_tags( $initial_room['title'] ) ); ?>" class="w-full h-full object-cover group-hover:scale-105 transition-all duration-500">
        </a>
      </div>

      <!-- Right Side: Content -->
      <div class="min-w-0 w-full [container-type:inline-size] flex flex-col justify-between h-full py-2 md:py-4 lg:py-6 pl-0 md:pl-2 lg:pl-6">
        <div class="w-full min-w-0">
          <!-- Top Tagline -->
          <div class="flex items-center gap-4 mb-3 lg:mb-4">
            <div class="w-8 h-px bg-[var(--vbl-hotel-accent)]"></div>
            <span id="vblOverviewRoomSubtitle" class="font-body text-[10px] tracking-[2px] uppercase text-[var(--vbl-hotel-accent)]">
              <?php echo esc_html( $initial_room['subtitle'] ); ?>
            </span>
          </div>
          <h2 id="vblOverviewRoomTitle" class="font-display text-[clamp(24px,7.5cqi,52px)] leading-[1.08] text-[#0d5257] uppercase mb-5 lg:mb-6 transition-opacity duration-300 w-full max-w-full break-words [text-wrap:balance]">
            <a id="vblOverviewRoomTitleLink" href="<?php echo esc_url( $initial_room['url'] ); ?>">
              <?php echo wp_kses_post( $initial_room['title'] ); ?>
            </a>
          </h2>
        </div>

        <!-- Indented Section: Text, Preview Image & Button all aligned to the exact same left guide -->
        <div class="pl-0 md:pl-6 lg:pl-12 xl:pl-16 flex flex-col items-start w-full">
          <!-- Description -->
          <p id="vblOverviewRoomDesc" class="font-body font-light text-[13px] lg:text-[14px] leading-relaxed text-black/70 max-w-[340px] mb-5 lg:mb-8 transition-opacity duration-300">
            <?php echo esc_html( $initial_room['description'] ); ?>
          </p>

          <!-- Next Slide Preview (Full color on mobile, subtle grayscale preview on tablet/desktop; links directly to that room) -->
          <a id="vblOverviewRoomNextImgLink" href="<?php echo esc_url( $initial_next_room['url'] ); ?>" class="block relative w-full aspect-[16/10] max-h-[220px] lg:max-h-[300px] mb-5 lg:mb-8 bg-gray-100 overflow-hidden md:opacity-40 md:hover:opacity-75 transition-opacity duration-300 cursor-pointer" title="<?php echo esc_attr( strip_tags( $initial_next_room['title'] ) ); ?>">
            <img id="vblOverviewRoomImgNext" src="<?php echo esc_url( $initial_next_room['image'] ); ?>" alt="<?php echo esc_attr( strip_tags( $initial_next_room['title'] ) ); ?>" class="w-full h-full object-cover md:grayscale transition-opacity duration-300">
          </a>

          <!-- Link + Mobile Arrows -->
          <div class="flex items-center justify-between w-full gap-4">
            <a id="vblOverviewRoomBtn" href="<?php echo esc_url( $initial_room['url'] ); ?>" class="vbl-btn-microsite">
              <span><?php echo esc_html( $rooms_btn_label ); ?></span>
              <svg viewBox="0 0 12 12" fill="none">
                <path d="M1 11L11 1H3.5M11 1V8.5" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
            </a>
            <?php if ( $has_multiple_rooms ) : ?>
            <div class="flex md:hidden items-center gap-2.5">
              <button type="button" class="vbl-overview-rooms-prev w-11 h-11 border border-[var(--vbl-hotel-accent)] text-[var(--vbl-hotel-accent)] bg-white flex items-center justify-center transition-colors cursor-pointer" aria-label="Quarto Anterior">
                <svg class="w-5 h-5" viewBox="0 0 30 30" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M28 15H1M1 15L14 2M1 15L14 28" />
                </svg>
              </button>
              <button type="button" class="vbl-overview-rooms-next w-11 h-11 border border-[var(--vbl-hotel-accent)] text-[var(--vbl-hotel-accent)] bg-white flex items-center justify-center transition-colors cursor-pointer" aria-label="Próximo Quarto">
                <svg class="w-5 h-5" viewBox="0 0 30 30" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M1 15H28M28 15L15 2M28 15L15 28" />
                </svg>
              </button>
            </div>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Rooms Data Payload -->
  <script type="application/json" id="vblOverviewRoomsData">
    <?php echo wp_json_encode( $rooms_slides ); ?>
  </script>

  <!-- Slider Controller -->
  <script>
  (function() {
    function initOverviewRoomsSlider() {
      var dataEl = document.getElementById('vblOverviewRoomsData');
      var prevBtns = document.querySelectorAll('.vbl-overview-rooms-prev, #vblOverviewRoomsPrev');
      var nextBtns = document.querySelectorAll('.vbl-overview-rooms-next, #vblOverviewRoomsNext');
      var imgMain = document.getElementById('vblOverviewRoomImgMain');
      var imgNext = document.getElementById('vblOverviewRoomImgNext');
      var titleEl = document.getElementById('vblOverviewRoomTitle');
      var subtitleEl = document.getElementById('vblOverviewRoomSubtitle');
      var descEl = document.getElementById('vblOverviewRoomDesc');
      var btnEl = document.getElementById('vblOverviewRoomBtn');
      var imgLink = document.getElementById('vblOverviewRoomImgLink');
      var nextImgLink = document.getElementById('vblOverviewRoomNextImgLink');
      var titleLink = document.getElementById('vblOverviewRoomTitleLink');

      if (!dataEl || !prevBtns.length || !nextBtns.length || !imgMain) return;

      var slides = [];
      try {
        slides = JSON.parse(dataEl.textContent);
      } catch(e) {
        return;
      }

      if (!slides || !slides.length) return;

      var currentIndex = 0;
      var isBusy = false;

      function renderSlide(index) {
        if (isBusy) return;
        isBusy = true;

        var currentSlide = slides[index];
        var nextIndex = (index + 1) % slides.length;
        var nextSlide = slides[nextIndex];

        // Fade out
        if (imgMain) imgMain.style.opacity = '0.2';
        if (titleEl) titleEl.style.opacity = '0';
        if (descEl) descEl.style.opacity = '0';
        if (imgNext) imgNext.style.opacity = '0';

        setTimeout(function() {
          if (imgMain) {
            imgMain.src = currentSlide.image;
            imgMain.alt = currentSlide.title.replace(/<[^>]*>?/gm, '');
            imgMain.style.opacity = '1';
          }
          if (titleEl) {
            titleEl.innerHTML = '<a id="vblOverviewRoomTitleLink" href="' + currentSlide.url + '">' + currentSlide.title + '</a>';
            titleEl.style.opacity = '1';
          }
          if (subtitleEl && currentSlide.subtitle) {
            subtitleEl.textContent = currentSlide.subtitle;
          }
          if (descEl) {
            descEl.textContent = currentSlide.description;
            descEl.style.opacity = '1';
          }
          if (btnEl) {
            btnEl.href = currentSlide.url;
          }
          if (imgLink) {
            imgLink.href = currentSlide.url;
          }
          if (imgNext) {
            imgNext.src = nextSlide.image;
            imgNext.alt = nextSlide.title.replace(/<[^>]*>?/gm, '');
            imgNext.style.opacity = '1';
          }
          if (nextImgLink) {
            nextImgLink.href = nextSlide.url;
            nextImgLink.title = nextSlide.title.replace(/<[^>]*>?/gm, '');
          }

          setTimeout(function() {
            isBusy = false;
          }, 200);
        }, 200);
      }

      nextBtns.forEach(function(nextBtn) {
        nextBtn.addEventListener('click', function(e) {
          e.preventDefault();
          currentIndex = (currentIndex + 1) % slides.length;
          renderSlide(currentIndex);
        });
      });

      prevBtns.forEach(function(prevBtn) {
        prevBtn.addEventListener('click', function(e) {
          e.preventDefault();
          currentIndex = (currentIndex - 1 + slides.length) % slides.length;
          renderSlide(currentIndex);
        });
      });
    }

    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', initOverviewRoomsSlider);
    } else {
      initOverviewRoomsSlider();
    }
  })();
  </script>
</section>

<!-- ====== 3. ATIVIDADES & EXPERIÊNCIAS ====== -->
<section id="atividades" class="w-full py-16 md:py-24 xl:py-32 bg-white text-black overflow-hidden">
  
  <!-- Title (Aligned to standard container grid) -->
  <div class="max-w-[1920px] mx-auto px-6 md:px-[6%] lg:px-[8.33%] mb-6 md:mb-10 lg:mb-12 xl:mb-14">
    <?php if ( ! empty( $exp_subtitle ) ) : ?>
    <div class="flex items-center gap-4 mb-3">
      <div class="w-8 h-px bg-[var(--vbl-hotel-accent)] flex-shrink-0"></div>
      <span class="font-body text-[10px] xl:text-[11px] tracking-[2px] uppercase text-[var(--vbl-hotel-accent)] font-medium">
        <?php echo esc_html( $exp_subtitle ); ?>
      </span>
    </div>
    <?php endif; ?>
    <h2 class="font-display text-[clamp(28px,4vw,64px)] leading-[1.08] text-[#0d5257] uppercase break-words [text-wrap:balance]">
      <?php echo wp_kses_post( $exp_title ); ?>
    </h2>
  </div>

  <!-- Mobile (< 768px) — Mosaico compacto igual ao Main (título → grelha alinhada → texto + botão) -->
  <div class="md:hidden px-6 flex flex-col gap-6">
    <!-- Grelha unificada de imagens (gap-4 uniforme) -->
    <div class="flex flex-col gap-4">
      <!-- Imagem Principal (proporção equilibrada 800/720 como no Main) -->
      <div class="w-full aspect-[800/720] bg-gray-100 overflow-hidden shadow-sm">
        <img src="<?php echo esc_url( $exp_img_center ); ?>" loading="lazy" decoding="async" class="w-full h-full object-cover" alt="Atividades">
      </div>

      <!-- 2 Colunas alinhadas (altura idêntica esquerda/direita) -->
      <div class="grid grid-cols-2 gap-4 items-stretch relative">
        <div class="flex flex-col gap-4">
          <div class="w-full aspect-[432/240] bg-gray-100 overflow-hidden shadow-sm">
            <img src="<?php echo esc_url( $exp_img_1 ); ?>" loading="lazy" decoding="async" class="w-full h-full object-cover" alt="Atividade">
          </div>
          <div class="w-full aspect-[432/240] bg-gray-100 overflow-hidden shadow-sm">
            <img src="<?php echo esc_url( $exp_img_2 ); ?>" loading="lazy" decoding="async" class="w-full h-full object-cover" alt="Atividade">
          </div>
        </div>
        <div class="relative w-full bg-gray-100 shadow-sm">
          <img src="<?php echo esc_url( $exp_img_right ); ?>" loading="lazy" decoding="async" class="absolute inset-0 w-full h-full object-cover" alt="Piscina interior">
          <div class="absolute -bottom-8 -right-4 z-10 w-24 pointer-events-none mix-blend-multiply">
            <?php vbl_render_tinted_svg( vbl_img( 'concha-cyan.svg' ), 'block w-full drop-shadow-md', 'aspect-ratio: 166 / 160;' ); ?>
          </div>
        </div>
      </div>
    </div>

    <!-- Descrição + Botão abaixo da grelha (como no Main) -->
    <div class="flex flex-col gap-6 pt-2">
      <p class="font-body font-light text-[15px] leading-relaxed text-black/70 max-w-[480px]">
        <?php echo nl2br( esc_html( $exp_desc ) ); ?>
      </p>
      
      <a href="<?php echo esc_url( $exp_btn_url ); ?>" class="vbl-btn-microsite self-start">
        <span><?php echo esc_html( $exp_btn_label ); ?></span>
        <svg viewBox="0 0 12 12" fill="none">
          <path d="M1 11L11 1M11 1H3.5M11 1V8.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
      </a>
    </div>
  </div>

  <!-- Tablet / Laptop / Desktop (>= 768px): Grelha Editorial de 3 Colunas Proporcional -->
  <div class="hidden md:flex max-w-[1920px] mx-auto pl-[6%] lg:pl-[8.33%] pr-0 relative items-end justify-between min-h-[440px] lg:min-h-[560px] xl:min-h-[720px] 2xl:min-h-[780px]">
    
    <!-- 1. Coluna Esquerda: Texto + Botão + 2 Imagens Ligeiramente Indentadas -->
    <div class="w-[33%] lg:w-[30%] xl:w-[28%] flex-shrink-0 min-w-0 flex flex-col justify-between self-stretch pr-3 lg:pr-4 2xl:pr-6 z-10">
      <!-- Topo: Texto e Botão alinhados à esquerda (sem indentação) -->
      <div class="pt-1 lg:pt-2">
        <p class="font-body font-light text-[clamp(12px,1vw,15px)] leading-[1.55] text-black/70 mb-5 lg:mb-8 max-w-[340px]">
          <?php echo nl2br( esc_html( $exp_desc ) ); ?>
        </p>
        
        <a href="<?php echo esc_url( $exp_btn_url ); ?>" class="vbl-btn-microsite max-w-full mb-6 lg:mb-10">
          <span><?php echo esc_html( $exp_btn_label ); ?></span>
          <svg viewBox="0 0 12 12" fill="none">
            <path d="M1 11L11 1M11 1H3.5M11 1V8.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
        </a>
      </div>

      <!-- Fundo: 2 Imagens sobrepostas ligeiramente indentadas à direita -->
      <div class="flex flex-col gap-3 lg:gap-4 xl:gap-5 2xl:gap-6 ml-[8%] lg:ml-[14%] xl:ml-[18%] w-[92%] lg:w-[86%] xl:w-[82%]">
        <div class="w-full aspect-[4/3] bg-gray-100 overflow-hidden shadow-sm">
          <img src="<?php echo esc_url( $exp_img_1 ); ?>" loading="lazy" decoding="async" class="w-full h-full object-cover" alt="Atividade">
        </div>
        <div class="w-full aspect-[4/3] bg-gray-100 overflow-hidden shadow-sm">
          <img src="<?php echo esc_url( $exp_img_2 ); ?>" loading="lazy" decoding="async" class="w-full h-full object-cover" alt="Atividade">
        </div>
      </div>
    </div>

    <!-- 2. Coluna Central: Imagem Grande Ajustada (Mais Larga e Alta) -->
    <div class="w-[42%] lg:w-[44%] xl:w-[45%] flex-shrink-0 min-w-0 self-stretch flex items-end px-1.5 lg:px-2 2xl:px-4">
      <div class="w-full h-full min-h-[440px] lg:min-h-[560px] xl:min-h-[720px] 2xl:min-h-[780px] bg-gray-100 overflow-hidden shadow-sm">
        <img src="<?php echo esc_url( $exp_img_center ); ?>" loading="lazy" decoding="async" class="w-full h-full object-cover" alt="Atividades">
      </div>
    </div>

    <!-- 3. Coluna Direita: Imagem até ao Limite da Página (pr-0) + Concha Decorativa -->
    <div class="w-[25%] lg:w-[26%] xl:w-[27%] flex-shrink-0 min-w-0 relative flex flex-col justify-end pl-1.5 lg:pl-2 2xl:pl-4">
      
      <!-- Concha Decorativa Sobreposta no canto superior esquerdo da foto -->
      <div class="absolute -top-12 lg:-top-16 xl:-top-28 -left-8 lg:-left-12 xl:-left-20 2xl:-left-24 z-20 w-24 lg:w-36 xl:w-56 2xl:w-64 pointer-events-none mix-blend-multiply">
        <?php vbl_render_tinted_svg( vbl_img( 'concha-cyan.svg' ), 'block w-full drop-shadow-md', 'aspect-ratio: 166 / 160;' ); ?>
      </div>
      
      <!-- Imagem Direita (vai até ao limite da página) -->
      <div class="w-full aspect-[3/4] 2xl:aspect-[416/480] bg-gray-100 overflow-hidden shadow-sm">
        <img src="<?php echo esc_url( $exp_img_right ); ?>" loading="lazy" decoding="async" class="w-full h-full object-cover" alt="Piscina interior">
      </div>
    </div>

  </div>
</section>
