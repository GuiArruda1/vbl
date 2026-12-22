<?php
/**
 * Template Name: Hotel — O Hotel
 * Template para a página "O Hotel" do Microsite (Apresentação da Unidade, Vídeo e Instalações).
 *
 * @package Vila_Baleira
 */

// Inclui o Header Transparente com branding do Hotel
require_once VBL_DIR . '/header-hotel.php';

// ACF Fields: Hero
$hero_bg = vbl_field( 'vbl_hhotel_hero_bg', false, vbl_img( 'hoteis/hero-foto.jpg' ) );
if ( is_array( $hero_bg ) ) {
    $hero_bg = isset( $hero_bg['url'] ) ? $hero_bg['url'] : '';
}
if ( empty( $hero_bg ) || ! is_string( $hero_bg ) ) {
    $hero_bg = vbl_img( 'hoteis/hero-foto.jpg' );
}

// ACF Fields: Apresentação da Unidade ("Conheça o Hotel")
$conheca_subtitle = vbl_field( 'vbl_hhotel_conheca_subtitle', false, 'APRESENTAÇÃO DA UNIDADE' );
if ( ! is_string( $conheca_subtitle ) ) $conheca_subtitle = 'APRESENTAÇÃO DA UNIDADE';

$conheca_title    = vbl_field( 'vbl_hhotel_conheca_title', false, 'CONHEÇA<br>O HOTEL' );
if ( ! is_string( $conheca_title ) ) $conheca_title = 'CONHEÇA<br>O HOTEL';

$conheca_p1       = vbl_field( 'vbl_hhotel_conheca_p1', false, 'Lorem ipsum dolor sit amet consectetur. Mi malesuada quisque adipiscing sed in tortor. Lorem quis sollicitudin quisque pellentesque risus. Diam elit faucibus enim pellentesque nisi orci neque leo. Aliquet dignissim dui tortor massa morbi scelerisque mi tincidunt. Quam id morbi tincidunt turpis ut eget amet metus. Lacinia enim sem vitae turpis ornare convallis cras.' );
if ( ! is_string( $conheca_p1 ) ) $conheca_p1 = '';

$conheca_p2       = vbl_field( 'vbl_hhotel_conheca_p2', false, '' );
if ( ! is_string( $conheca_p2 ) ) $conheca_p2 = '';

$conheca_img      = vbl_field( 'vbl_hhotel_conheca_img', false, vbl_img( 'hoteis/porto-santo-520x400.jpg' ) );
if ( is_array( $conheca_img ) ) {
    $conheca_img = isset( $conheca_img['url'] ) ? $conheca_img['url'] : '';
}
if ( empty( $conheca_img ) || ! is_string( $conheca_img ) ) {
    $conheca_img = vbl_img( 'hoteis/porto-santo-520x400.jpg' );
}

// ACF Fields: Vídeo
$video_tagline = vbl_field( 'vbl_hhotel_video_tagline', false, 'THE ESSENCE OF FAMILY' );
if ( ! is_string( $video_tagline ) ) $video_tagline = 'THE ESSENCE OF FAMILY';

$video_title   = vbl_field( 'vbl_hhotel_video_title', false, 'VILA BALEIRA<br><em>PORTO SANTO</em>' );
if ( ! is_string( $video_title ) ) $video_title = 'VILA BALEIRA<br><em>PORTO SANTO</em>';

$video_bg      = vbl_field( 'vbl_hhotel_video_bg', false, vbl_img( 'sobre-fotografia.jpg' ) );
if ( is_array( $video_bg ) ) {
    $video_bg = isset( $video_bg['url'] ) ? $video_bg['url'] : '';
}
if ( empty( $video_bg ) || ! is_string( $video_bg ) ) {
    $video_bg = vbl_img( 'sobre-fotografia.jpg' );
}

$video_url     = vbl_field( 'vbl_hhotel_video_url', false, 'https://www.youtube.com/watch?v=WN8c9XwUx9s' );
if ( ! is_string( $video_url ) ) $video_url = '';
$video_embed   = function_exists( 'vbl_get_youtube_embed_url' ) ? vbl_get_youtube_embed_url( $video_url ) : '';

// ACF Fields: Instalações & Áreas Comuns
$inst_subtitle = vbl_field( 'vbl_hhotel_inst_subtitle', false, 'INSTALAÇÕES & ÁREAS COMUNS' );
if ( ! is_string( $inst_subtitle ) ) $inst_subtitle = 'INSTALAÇÕES & ÁREAS COMUNS';

// Repeater de Instalações (Meta Box Nativa do WordPress com fallback)
$raw_instalacoes = get_post_meta( get_the_ID(), 'vbl_hhotel_instalacoes', true );
if ( empty( $raw_instalacoes ) || ! is_array( $raw_instalacoes ) ) {
    $raw_instalacoes = vbl_field( 'vbl_hhotel_instalacoes', false, array() );
}
$instalacoes = array();

if ( is_array( $raw_instalacoes ) && ! empty( $raw_instalacoes ) ) {
    foreach ( $raw_instalacoes as $raw_item ) {
        if ( ! is_array( $raw_item ) ) {
            continue;
        }
        $it_title = isset( $raw_item['title'] ) && is_scalar( $raw_item['title'] ) ? (string) $raw_item['title'] : '';
        $it_desc  = isset( $raw_item['description'] ) && is_scalar( $raw_item['description'] ) ? (string) $raw_item['description'] : '';

        $it_img = isset( $raw_item['image'] ) ? $raw_item['image'] : '';
        $it_img_id = isset( $raw_item['image_id'] ) ? (int) $raw_item['image_id'] : 0;
        if ( is_array( $it_img ) ) {
            $it_img = isset( $it_img['url'] ) ? $it_img['url'] : '';
        } elseif ( is_numeric( $it_img ) ) {
            $it_img_id = (int) $it_img;
            $it_img = wp_get_attachment_image_url( $it_img_id, 'full' ) ?: '';
        }
        if ( ! empty( $it_img ) && function_exists( 'vbl_get_highres_image_url' ) ) {
            $it_img = vbl_get_highres_image_url( $it_img, $it_img_id );
        }

        $it_thumb = isset( $raw_item['thumb'] ) ? $raw_item['thumb'] : '';
        $it_thumb_id = isset( $raw_item['thumb_id'] ) ? (int) $raw_item['thumb_id'] : 0;
        if ( is_array( $it_thumb ) ) {
            $it_thumb = isset( $it_thumb['url'] ) ? $it_thumb['url'] : '';
        } elseif ( is_numeric( $it_thumb ) ) {
            $it_thumb_id = (int) $it_thumb;
            $it_thumb = wp_get_attachment_image_url( $it_thumb_id, 'full' ) ?: '';
        }
        if ( ! empty( $it_thumb ) && function_exists( 'vbl_get_highres_image_url' ) ) {
            $it_thumb = vbl_get_highres_image_url( $it_thumb, $it_thumb_id );
        }

        if ( ! empty( $it_title ) || ! empty( $it_img ) ) {
            $instalacoes[] = array(
                'title'       => $it_title,
                'description' => $it_desc,
                'image'       => $it_img ?: vbl_img( 'sobre-fotografia.jpg' ),
                'thumb'       => $it_thumb,
            );
        }
    }
}

if ( empty( $instalacoes ) ) {
    $instalacoes = array(
        array(
            'title'       => 'RECEÇÃO',
            'description' => 'Quam consectetur sodales mattis id commodo urna. In non vitae amet enim. Ipsum vitae felis at purus nam nibh tincidunt. Lorem ipsum dolor sit amet consectetur. Habitasse elementum quam ullamcorper id euismod amet. Nisl ac ultricies augue ante tortor consequat.',
            'image'       => vbl_img( 'sobre-fotografia.jpg' ),
            'thumb'       => vbl_img( 'hoteis/village-680x400.jpg' ),
        ),
        array(
            'title'       => 'PISCINAS & EXTERIORES',
            'description' => 'Aliquet dignissim dui tortor massa morbi scelerisque mi tincidunt. Quam id morbi tincidunt turpis ut eget amet metus. Lacinia enim sem vitae turpis ornare convallis cras.',
            'image'       => vbl_img( 'hoteis/porto-santo-760x760.jpg' ),
            'thumb'       => vbl_img( 'hoteis/porto-santo-520x400.jpg' ),
        ),
        array(
            'title'       => 'SPA & BEM-ESTAR',
            'description' => 'Elementum mauris dolor vitae at porttitor. Consequat sapien facilisi platea viverra. Facilisi a viverra sollicitudin euismod. Nisl ac ultricies augue ante tortor consequat quam porttitor.',
            'image'       => vbl_img( 'hoteis/suites-680x400.jpg' ),
            'thumb'       => vbl_img( 'hoteis/funchal-680x400.jpg' ),
        ),
    );
}
?>

<main class="w-full bg-white text-black overflow-hidden">

  <!-- ==========================================
       1. HERO HEADER BANNER
  =========================================== -->
  <section class="relative w-full h-[280px] sm:h-[360px] max-h-[360px] overflow-hidden bg-black flex items-end vbl-hotel-subpage-hero">
    <div class="absolute inset-0 z-0">
      <img src="<?php echo esc_url( $hero_bg ); ?>" alt="Hotel Vila Baleira" class="w-full h-full object-cover object-center filter brightness-[0.85]">
      <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-black/50"></div>
    </div>
  </section>

  <!-- ==========================================
       2. CONHEÇA O HOTEL (Apresentação da Unidade)
  =========================================== -->
  <section id="conheca-o-hotel" class="w-full py-16 md:py-20 lg:py-28 xl:py-32 bg-white">
    <div class="max-w-[1920px] mx-auto px-6 md:px-10 xl:px-[8.33%] grid grid-cols-1 md:grid-cols-[minmax(0,5fr)_minmax(0,7fr)] gap-10 md:gap-10 lg:gap-16 xl:gap-20 items-center md:items-start">
      
      <!-- Coluna Esquerda: Imagem com Concha Sobreposta -->
      <div class="min-w-0 relative flex justify-start">
        <div class="relative w-full lg:max-w-[480px] aspect-[4/3] md:aspect-[500/550] shadow-sm">
          <img src="<?php echo esc_url( $conheca_img ); ?>" alt="<?php echo esc_attr( strip_tags( $conheca_title ) ); ?>" class="w-full h-full object-cover">
          
          <!-- Concha Decorativa em Outline Ciano Sobreposta (Canto inferior direito) -->
          <div class="absolute bottom-2 lg:bottom-4 -right-8 md:-right-10 lg:-right-16 xl:-right-20 z-10 w-32 md:w-36 lg:w-48 xl:w-56 pointer-events-none">
            <?php vbl_render_tinted_svg( vbl_img( 'concha-cyan.svg' ), 'block w-full', 'aspect-ratio: 166 / 160;' ); ?>
          </div>
        </div>
      </div>

      <!-- Coluna Direita: Subtítulo, Título e Parágrafos Indentados -->
      <div class="min-w-0 w-full [container-type:inline-size] flex flex-col items-start justify-start pt-2 lg:pt-4">
        
        <!-- Subtítulo -->
        <div class="flex items-center gap-3 mb-4">
          <div class="w-8 h-px bg-[var(--vbl-hotel-accent)] flex-shrink-0"></div>
          <span class="font-body text-[11px] xl:text-[12px] tracking-[2px] uppercase text-[var(--vbl-hotel-accent)] font-medium">
            <?php echo esc_html( $conheca_subtitle ); ?>
          </span>
        </div>

        <!-- Título Display -->
        <h2 class="font-display text-[clamp(24px,8.2cqi,60px)] leading-[1.08] tracking-[1.5px] uppercase text-[#0d5257] mb-6 md:mb-7 lg:mb-10 font-normal w-full max-w-full break-words [text-wrap:balance]">
          <?php echo wp_kses_post( $conheca_title ); ?>
        </h2>

        <!-- Parágrafos de Apresentação Indentados à Direita (como no design) -->
        <div class="flex flex-col gap-5 max-w-[460px] xl:max-w-[490px] md:ml-4 lg:ml-12 xl:ml-16 font-body font-light text-[13px] sm:text-[14px] xl:text-[15px] leading-[22px] xl:leading-[24px] text-[#4a4a4a]">
          <p>
            <?php echo nl2br( esc_html( $conheca_p1 ) ); ?>
          </p>
          <?php if ( ! empty( $conheca_p2 ) ) : ?>
            <p>
              <?php echo nl2br( esc_html( $conheca_p2 ) ); ?>
            </p>
          <?php endif; ?>
        </div>

      </div>

    </div>
  </section>

  <!-- ==========================================
       3. BANNER DE VÍDEO (The Essence of Family)
  =========================================== -->
  <section class="relative w-full h-[460px] md:h-[540px] lg:h-[600px] min-h-[460px] md:min-h-[540px] lg:min-h-[600px] overflow-hidden bg-black flex items-center justify-center">
    <!-- Imagem de Fundo -->
    <div class="absolute inset-0 z-0">
      <img src="<?php echo esc_url( $video_bg ); ?>" alt="Vila Baleira Porto Santo" class="w-full h-full object-cover object-center filter brightness-[0.75]">
      <div class="absolute inset-0 bg-black/25"></div>
    </div>

    <!-- Conteúdo Centralizado / Layout com Play Button à Direita -->
    <div class="relative z-10 max-w-[1920px] w-full mx-auto px-6 md:px-10 lg:px-12 xl:px-[8.33%] flex flex-col md:flex-row items-center justify-between gap-8 md:gap-10 lg:gap-12">
      
      <!-- Lado Esquerdo: Tagline e Título (Alinhados ao Centro) -->
      <div class="min-w-0 w-full md:w-[58%] lg:w-[56%] flex flex-col items-center text-center gap-4">
        <div class="flex items-center justify-center gap-3 sm:gap-4">
          <div class="w-8 lg:w-10 h-px bg-[var(--vbl-hotel-accent)] flex-shrink-0"></div>
          <span class="font-body text-[11px] xl:text-[13px] tracking-[2px] uppercase text-white/95 font-light text-center">
            <?php echo esc_html( $video_tagline ); ?>
          </span>
          <div class="w-8 lg:w-10 h-px bg-[var(--vbl-hotel-accent)] flex-shrink-0"></div>
        </div>
        <h2 class="font-display text-[clamp(28px,3.2vw,56px)] uppercase tracking-[1.5px] text-white leading-[1.08] drop-shadow-md text-center max-w-full break-words [text-wrap:balance]">
          <?php echo wp_kses_post( $video_title ); ?>
        </h2>
      </div>

      <!-- Lado Direito: Botão Play de Vídeo (Como no design e em O Grupo) -->
      <?php if ( ! empty( $video_url ) ) : ?>
      <div class="flex items-center justify-center w-full md:w-[42%] lg:w-[44%]">
        <button type="button" id="vblHotelVideoOpen" class="cursor-pointer opacity-85 hover:opacity-100 hover:scale-105 active:scale-95 transition-all duration-300 focus:outline-none w-[110px] sm:w-[125px] lg:w-[140px] xl:w-[152px]" aria-label="Reproduzir Vídeo">
          <img src="<?php echo vbl_img( 'ogrupo/play-icon.svg' ); ?>" alt="Reproduzir" class="w-full h-auto">
        </button>
      </div>
      <?php endif; ?>

    </div>
  </section>

  <!-- ==========================================
       4. INSTALAÇÕES & ÁREAS COMUNS (Carrossel / Receção)
  =========================================== -->
  <section id="instalacoes" class="w-full py-20 lg:py-28 xl:py-36 bg-white overflow-hidden">
    <div class="max-w-[1920px] mx-auto px-4 sm:px-8 xl:px-[5%] 2xl:px-[8.33%] relative">
      
      <?php $has_multiple_inst = is_array( $instalacoes ) && count( $instalacoes ) > 1; ?>
      <div id="vblHotelInstalacoesSlider" class="relative <?php echo $has_multiple_inst ? 'px-2 sm:px-4 md:px-16 lg:px-20 xl:px-24' : 'px-0'; ?>">

        <?php if ( $has_multiple_inst ) : ?>
        <!-- Seta Esquerda (Tablet & Desktop: centralizada verticalmente na borda externa) -->
        <button type="button" class="vbl-slider-prev hidden md:flex absolute left-1 lg:left-4 xl:left-6 top-1/2 -translate-y-1/2 z-20 w-11 h-11 lg:w-12 lg:h-12 bg-transparent border border-[var(--vbl-hotel-accent)] text-[var(--vbl-hotel-accent)] hover:bg-[var(--vbl-hotel-accent)] hover:text-white hover:border-[var(--vbl-hotel-accent)] items-center justify-center transition-all duration-300 cursor-pointer hover:shadow-sm" aria-label="Instalação Anterior">
          <svg class="w-5 h-5 sm:w-6 sm:h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M19 12H5M12 19l-7-7 7-7" />
          </svg>
        </button>
        <?php endif; ?>

        <!-- Slides Wrapper -->
        <div class="relative w-full">
          <?php 
          $total_inst = max( 1, count( $instalacoes ) );
          foreach ( $instalacoes as $index => $item ) : 
              $is_active  = ( $index === 0 );
              $next_idx   = ( $index + 1 ) % $total_inst;
              $thumb_img  = ! empty( $item['thumb'] ) ? $item['thumb'] : ( isset( $instalacoes[ $next_idx ]['image'] ) ? $instalacoes[ $next_idx ]['image'] : '' );
              if ( is_array( $thumb_img ) ) {
                  $thumb_img = isset( $thumb_img['url'] ) ? $thumb_img['url'] : '';
              }
              $main_img   = ! empty( $item['image'] ) ? ( is_array( $item['image'] ) ? ( $item['image']['url'] ?? '' ) : (string) $item['image'] ) : vbl_img( 'sobre-fotografia.jpg' );
              $item_title = isset( $item['title'] ) && is_scalar( $item['title'] ) ? (string) $item['title'] : '';
              $item_desc  = isset( $item['description'] ) && is_scalar( $item['description'] ) ? (string) $item['description'] : '';
          ?>
          <div class="vbl-instalacao-slide <?php echo $is_active ? 'flex' : 'hidden'; ?> flex-col md:flex-row items-center justify-between gap-8 md:gap-10 lg:gap-12 xl:gap-16 transition-opacity duration-500" data-slide="<?php echo esc_attr( $index ); ?>">
            
            <!-- Lado Esquerdo: Info da Instalação + Miniatura Próxima -->
            <div class="w-full md:w-[46%] xl:w-[45%] min-w-0 [container-type:inline-size] flex flex-col justify-between">
              
              <div class="w-full min-w-0">
                <!-- Subtítulo -->
                <div class="flex items-center gap-3 mb-3">
                  <div class="w-8 h-px bg-[var(--vbl-hotel-accent)] flex-shrink-0"></div>
                  <span class="font-body text-[10px] xl:text-[11px] tracking-[2px] uppercase text-[var(--vbl-hotel-accent)] font-medium">
                    <?php echo esc_html( $inst_subtitle ); ?>
                  </span>
                </div>

                <!-- Título da Instalação -->
                <h2 class="font-display text-[clamp(26px,9.5cqi,54px)] leading-[1.06] tracking-[1.5px] uppercase text-[#0d5257] mb-4 lg:mb-5 font-normal w-full max-w-full break-words">
                  <?php echo esc_html( $item_title ); ?>
                </h2>

                <!-- Descrição Indentada -->
                <p class="font-body font-light text-[13px] lg:text-[14px] xl:text-[15px] leading-relaxed text-[#555555] mb-6 sm:mb-8 max-w-[440px] md:ml-6 lg:ml-12 xl:ml-16">
                  <?php echo nl2br( esc_html( $item_desc ) ); ?>
                </p>
              </div>

              <!-- Miniatura da Próxima Área / Instalação Alinhada à Esquerda (visível em tablet e desktop) -->
              <?php if ( $has_multiple_inst && ! empty( $thumb_img ) ) : ?>
              <div class="hidden md:block md:ml-6 lg:ml-12 xl:ml-16 vbl-slider-next-thumb w-full max-w-[240px] lg:max-w-[340px] xl:max-w-[380px] aspect-[4/3] bg-gray-100 overflow-hidden shadow-xs cursor-pointer group relative" title="Ver próxima instalação">
                <img src="<?php echo esc_url( $thumb_img ); ?>" alt="Área adjacente" class="w-full h-full object-cover opacity-75 group-hover:opacity-100 transition-all duration-300">
                <div class="absolute inset-0 bg-black/5 group-hover:bg-transparent transition-colors"></div>
              </div>
              <?php endif; ?>

            </div>

            <!-- Lado Direito: Fotografia Principal com Seta Sobreposta na Borda -->
            <div class="w-full md:w-[52%] xl:w-[53%] min-w-0 flex items-center justify-center md:justify-end">
              <div class="relative w-full md:max-w-[560px] xl:max-w-[620px] aspect-[4/3] md:aspect-[1.05/1]">
                
                <?php if ( $has_multiple_inst ) : ?>
                <!-- Seta Esquerda (Mobile <768px: simétrica sobre a lateral esquerda da foto) -->
                <button type="button" class="vbl-slider-prev flex md:hidden absolute -left-4 sm:-left-6 top-1/2 -translate-y-1/2 z-20 w-11 h-11 sm:w-12 sm:h-12 bg-white/90 border border-[var(--vbl-hotel-accent)] text-[var(--vbl-hotel-accent)] hover:bg-[var(--vbl-hotel-accent)] hover:text-white hover:border-[var(--vbl-hotel-accent)] items-center justify-center transition-all duration-300 cursor-pointer shadow-sm" aria-label="Instalação Anterior">
                  <svg class="w-5 h-5 sm:w-6 sm:h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M19 12H5M12 19l-7-7 7-7" />
                  </svg>
                </button>
                <?php endif; ?>

                <!-- Foto Principal com cantos nítidos -->
                <div class="w-full h-full overflow-hidden bg-gray-100 shadow-sm">
                  <img src="<?php echo esc_url( $main_img ); ?>" alt="<?php echo esc_attr( $item_title ); ?>" class="w-full h-full object-cover">
                </div>

                <?php if ( $has_multiple_inst ) : ?>
                <!-- Seta Direita (Seguinte) Sobreposta à lateral direita da foto (como no Figma) -->
                <button type="button" class="vbl-slider-next absolute -right-4 sm:-right-6 md:-right-7 xl:-right-8 top-1/2 -translate-y-1/2 z-20 w-11 h-11 lg:w-12 lg:h-12 bg-white/90 md:bg-transparent border border-[var(--vbl-hotel-accent)] text-[var(--vbl-hotel-accent)] hover:bg-[var(--vbl-hotel-accent)] hover:text-white hover:border-[var(--vbl-hotel-accent)] flex items-center justify-center transition-all duration-300 cursor-pointer shadow-sm md:shadow-none hover:shadow-sm" aria-label="Instalação Seguinte">
                  <svg class="w-5 h-5 sm:w-6 sm:h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M5 12h14M12 5l7 7-7 7" />
                  </svg>
                </button>
                <?php endif; ?>

              </div>
            </div>

          </div>
          <?php endforeach; ?>
        </div>

      </div>

    </div>
  </section>

  <!-- ==========================================
       5. NEWSLETTER DO MICROSITE
  =========================================== -->
  <?php
  if ( file_exists( VBL_DIR . '/template-parts/section-newsletter.php' ) ) {
      get_template_part( 'template-parts/section-newsletter' );
  }
  ?>

</main>

<!-- ==========================================
     MODAL DE VÍDEO
=========================================== -->
<?php if ( ! empty( $video_embed ) ) : ?>
<div id="vblHotelVideoModal" class="fixed inset-0 z-[99999] hidden items-center justify-center p-4 transition-opacity duration-300" style="position: fixed; inset: 0; z-index: 99999;" role="dialog" aria-modal="true" aria-label="Vídeo do Hotel">
  <!-- Backdrop Blur (clicar fora fecha) -->
  <div class="absolute inset-0 bg-black/85 backdrop-blur-md cursor-pointer" id="vblHotelVideoBackdrop"></div>

  <!-- Content Box (Vídeo 16:9 Centralizado com botão fechar ancorado no topo do vídeo como em O Grupo) -->
  <div class="relative z-20 w-[92%] max-w-[1000px] flex flex-col transition-all duration-300 ease-out" id="vblHotelVideoContent">
    <!-- Barra superior com botão fechar X como na página O Grupo -->
    <div class="flex justify-end w-full mb-3">
      <button type="button"
        id="vblHotelVideoClose"
        class="w-11 h-11 flex items-center justify-center bg-transparent border-0 cursor-pointer p-0 opacity-80 hover:opacity-100 hover:scale-110 active:scale-95 transition-all duration-200 focus:outline-none"
        aria-label="Fechar vídeo"
        title="Fechar (Esc)">
        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
          <line x1="18" y1="6" x2="6" y2="18"/>
          <line x1="6" y1="6" x2="18" y2="18"/>
        </svg>
      </button>
    </div>

    <!-- Iframe Container 16:9 universal com padding-bottom 56.25% -->
    <div class="relative w-full pb-[56.25%] h-0 overflow-hidden bg-black rounded shadow-2xl">
      <iframe id="vblHotelVideoIframe" class="absolute top-0 left-0 w-full h-full border-0" src="" data-src="<?php echo esc_url( $video_embed ); ?>" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
    </div>
  </div>
</div>
<?php endif; ?>

<!-- ==========================================
     SCRIPTS ESPECÍFICOS DO TEMPLATE
=========================================== -->
<script>
document.addEventListener('DOMContentLoaded', function() {
  // 1. Slider Instalações
  const slides = document.querySelectorAll('.vbl-instalacao-slide');
  const prevBtns = document.querySelectorAll('.vbl-slider-prev');
  const nextBtns = document.querySelectorAll('.vbl-slider-next');
  let currentSlide = 0;

  function showSlide(index) {
    if (!slides.length) return;
    if (index >= slides.length) currentSlide = 0;
    else if (index < 0) currentSlide = slides.length - 1;
    else currentSlide = index;

    slides.forEach((slide, i) => {
      if (i === currentSlide) {
        slide.classList.remove('hidden');
        slide.classList.add('flex');
      } else {
        slide.classList.add('hidden');
        slide.classList.remove('flex');
      }
    });
  }

  prevBtns.forEach(btn => {
    btn.addEventListener('click', () => showSlide(currentSlide - 1));
  });

  nextBtns.forEach(btn => {
    btn.addEventListener('click', () => showSlide(currentSlide + 1));
  });

  const thumbBtns = document.querySelectorAll('.vbl-slider-next-thumb');
  thumbBtns.forEach(thumb => {
    thumb.addEventListener('click', () => showSlide(currentSlide + 1));
  });

  // 2. Modal de Vídeo
  const videoModal = document.getElementById('vblHotelVideoModal');
  const videoOpenBtn = document.getElementById('vblHotelVideoOpen');
  const videoCloseBtn = document.getElementById('vblHotelVideoClose');
  const videoBackdrop = document.getElementById('vblHotelVideoBackdrop');
  const videoIframe = document.getElementById('vblHotelVideoIframe');

  if (videoModal && videoOpenBtn && videoIframe) {
    videoOpenBtn.addEventListener('click', function() {
      videoIframe.src = videoIframe.getAttribute('data-src');
      videoModal.classList.remove('hidden');
      videoModal.classList.add('flex');
      document.body.style.overflow = 'hidden';
    });

    const closeModal = function() {
      videoIframe.src = '';
      videoModal.classList.add('hidden');
      videoModal.classList.remove('flex');
      document.body.style.overflow = '';
    };

    if (videoCloseBtn) {
      videoCloseBtn.addEventListener('click', closeModal);
    }
    if (videoBackdrop) {
      videoBackdrop.addEventListener('click', closeModal);
    }

    videoModal.addEventListener('click', function(e) {
      if (e.target === videoModal) {
        closeModal();
      }
    });

    document.addEventListener('keydown', function(e) {
      if (e.key === 'Escape' && !videoModal.classList.contains('hidden')) {
        closeModal();
      }
    });
  }
});
</script>

<?php 
// Inclui o Footer independente do Hotel
get_footer('hotel');
