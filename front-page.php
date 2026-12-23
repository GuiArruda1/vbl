<?php
/**
 * Template Name: Homepage
 * Front Page Template
 *
 * @package Vila_Baleira
 */

get_header();

// ACF fields with Customizer fallback
$banner_subtitle = vbl_field( 'vbl_banner_subtitle', false, 'The essence of hospitality' );
$banner_line1    = vbl_field( 'vbl_banner_line1', false, 'Lorem UT & Ipsum SIT' );
$banner_line2    = vbl_field( 'vbl_banner_line2', false, '' );
if ( 0 === strcasecmp( trim( (string) $banner_line2 ), 'Hotel holding' ) ) {
    $banner_line2 = '';
}
$banner_img      = vbl_field( 'vbl_banner_image', false, vbl_img( 'banner-principal.jpg' ) );
$sobre_subtitle  = vbl_field( 'vbl_sobre_subtitle', false, 'Descubra o nosso grupo' );
$sobre_title     = vbl_field( 'vbl_sobre_title', false, 'Vila baleira<br>Hotel holding' );
$sobre_text      = vbl_field( 'vbl_sobre_text', false, 'No Grupo Vila Baleira, proporcionamos experiências autênticas que valorizam o bem-estar e a ligação à natureza. Entre a beleza natural da Madeira e a tranquilidade do Porto Santo, os nossos hotéis são verdadeiros refúgios onde criamos memórias únicas, num ambiente saudável e culturalmente rico.' );
$sobre_img       = vbl_field( 'vbl_sobre_image', false, vbl_img( 'sobre-fotografia.jpg' ) );
$sobre_link      = vbl_field( 'vbl_sobre_link', false, '/o-grupo' );

// Frase 1
$frase1_line1 = vbl_field( 'vbl_frase1_line1', false, 'Criamos momentos' );
$frase1_line2 = vbl_field( 'vbl_frase1_line2', false, '"sem tempo" para' );
$frase1_line3 = vbl_field( 'vbl_frase1_line3', false, 'memórias eternas.' );
$frase1_bg    = vbl_field( 'vbl_frase1_bg', false, vbl_img( 'frase1-bg.jpg' ) );

// Hotéis
$hoteis_subtitle  = vbl_field( 'vbl_hoteis_subtitle', false, 'Vila baleira' );
$hoteis_lista = array();
for ($i = 1; $i <= 5; $i++) {
    $t = vbl_field("vbl_h_{$i}_title", false, "");
    if ( $t ) {
        $img_b = vbl_field("vbl_h_{$i}_img_big", false, "");
        $img_s = vbl_field("vbl_h_{$i}_img_small", false, "");
        if ( empty($img_s) ) { $img_s = $img_b; }

        $hoteis_lista[] = array(
            'title'     => $t,
            'text'      => vbl_field("vbl_h_{$i}_text", false, ""),
            'img_big'   => $img_b,
            'img_small' => $img_s,
            'link'      => vbl_field("vbl_h_{$i}_link", false, "/hoteis")
        );
    }
}
if ( empty($hoteis_lista) ) {
    // Fallback Mock
    $hoteis_lista[] = array(
        'title'     => 'Funchal',
        'text'      => 'Localizado na zona do Lido, oferece um ambiente moderno e equilibrado entre tranquilidade e a energia da cidade, a poucos minutos do centro do Funchal e perto de várias atrações turísticas.',
        'img_big'   => vbl_img( 'hoteis-800x800.jpg' ),
        'img_small' => vbl_img( 'hoteis-520x480.jpg' ),
        'link'      => '/hoteis',
    );
    $hoteis_lista[] = array(
        'title'     => 'Porto Santo',
        'text'      => 'Descubra o paraíso no Vila Baleira Porto Santo. Um resort All Inclusive ideal para famílias, onde a praia dourada e o bem-estar se unem.',
        'img_big'   => vbl_img( 'sobre-fotografia.jpg' ),
        'img_small' => vbl_img( 'ilhas-416x480.jpg' ),
        'link'      => '/hoteis',
    );
}
$h_first = $hoteis_lista[0];

// Ilhas
$ilhas_subtitle   = vbl_field( 'vbl_ilhas_subtitle', false, 'Explore as ilhas da' );
$ilhas_title      = vbl_field( 'vbl_ilhas_title', false, "madeira e<br>porto santo" );
$ilhas_text       = vbl_field( 'vbl_ilhas_text', false, 'Lacus eget parturient non ut semper donec nunc eget. Quis netus diam ullamcorper purus. Lorem ipsum dolor sit amet consectetur. Lacus eget parturient non ut semper donec nunc eget.' );
$ilhas_img_main   = vbl_field( 'vbl_ilhas_img_main', false, vbl_img( 'ilhas-800x720.jpg' ) );
$ilhas_img_left   = vbl_field( 'vbl_ilhas_img_left', false, vbl_img( 'ilhas-416x480.jpg' ) );
$ilhas_img_top    = vbl_field( 'vbl_ilhas_img_top', false, vbl_img( 'ilhas-432x240-2.jpg' ) );
$ilhas_img_bottom = vbl_field( 'vbl_ilhas_img_bottom', false, vbl_img( 'ilhas-432x240-1.jpg' ) );
$ilhas_link       = vbl_field( 'vbl_ilhas_link', false, '#' );

// Frase 2
$frase2_line1 = trim( (string) vbl_field( 'vbl_frase2_line1', false, 'Descubra um' ) );
$frase2_line2 = trim( (string) vbl_field( 'vbl_frase2_line2', false, 'mundo de' ) );
$frase2_line3 = trim( (string) vbl_field( 'vbl_frase2_line3', false, '' ) );
$frase2_line3_lower = function_exists( 'mb_strtolower' ) ? mb_strtolower( $frase2_line3, 'UTF-8' ) : strtolower( $frase2_line3 );
if ( ( 'paraísos.' === $frase2_line3_lower || 'paraisos.' === $frase2_line3_lower ) && 0 !== strcasecmp( $frase2_line1, 'Descubra um' ) ) {
    $frase2_line3 = '';
}
$frase2_desc  = trim( (string) vbl_field( 'vbl_frase2_desc', false, '' ) );
?>

  <!-- ====== BANNER ====== -->
  <section class="relative w-full h-[75vh] min-h-[660px] sm:min-h-[720px] lg:h-screen lg:max-h-[990px] overflow-hidden">
    <!-- Header transparente sobre banner -->
    <div class="absolute top-0 left-0 w-full h-20 lg:h-[112px] xl:h-[144px] z-20">
      <div class="max-w-[1920px] mx-auto h-full flex items-center justify-between px-6 xl:px-10">
        <nav class="font-body hidden lg:flex items-center gap-4 xl:gap-10">
          <?php
          wp_nav_menu( array(
              'theme_location' => 'primary',
              'container'      => false,
              'items_wrap'     => '%3$s',
              'fallback_cb'    => 'vbl_fallback_menu_transparent',
              'walker'         => new VBL_Nav_Walker( 'transparent' ),
          ) );
          ?>
        </nav>
        <a href="<?php echo esc_url( function_exists( 'pll_home_url' ) ? pll_home_url() : home_url( '/' ) ); ?>" class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 flex flex-col items-center gap-2">
          <img src="<?php echo vbl_img( 'logo-top-white.svg' ); ?>" alt="<?php bloginfo( 'name' ); ?>" class="h-7 lg:h-9 xl:h-[48px] w-auto">
          <img src="<?php echo vbl_img( 'logo-bottom-white.svg' ); ?>" alt="" class="h-[10px] lg:h-[12px] xl:h-[14px] w-auto">
        </a>
        <div class="font-body hidden lg:flex items-center gap-4 xl:gap-10">
          <a href="<?php echo esc_url( function_exists( 'vbl_resolve_url' ) ? vbl_resolve_url( '/contactos' ) : home_url( '/contactos' ) ); ?>" class="vbl-nav-link-white text-[12px] xl:text-[14px] tracking-[1.1px] xl:tracking-[1.4px] uppercase text-white whitespace-nowrap"><?php echo esc_html( function_exists( 'vbl__' ) ? vbl__( 'Contactos' ) : 'Contactos' ); ?></a>
          <?php if ( function_exists( 'vbl_render_language_switcher' ) ) { vbl_render_language_switcher( 'white' ); } ?>
          	<a href="#reservas" class="group vbl-btn-reservar flex items-center gap-6 xl:gap-16 px-3 xl:px-4 py-2 border border-white text-white text-[12px] xl:text-[14px] tracking-[1.1px] xl:tracking-[1.4px] uppercase transition-all duration-500 ease-in-out whitespace-nowrap">
				<span><?php echo esc_html( function_exists( 'vbl__' ) ? vbl__( 'Reservar' ) : 'Reservar' ); ?></span>
				<img src="<?php echo vbl_img( 'seta-branca.svg' ); ?>" alt="" class="w-[10px] h-[10px] transition-transform duration-300 group-hover:rotate-45">
			</a>			
        </div>
        <button class="lg:hidden w-8 h-8 flex flex-col items-center justify-center gap-1.5 menu-toggle" aria-label="<?php echo esc_attr( function_exists( 'vbl__' ) ? vbl__( 'Menu' ) : 'Menu' ); ?>">
          <span class="w-6 h-px bg-white"></span><span class="w-6 h-px bg-white"></span><span class="w-4 h-px bg-white self-end"></span>
        </button>
		<!-- reservar semi mobile -->
		<a href="#reservas" class="hidden [@media(min-width:426px)_and_(max-width:1023px)]:flex font-body group items-center gap-16 px-4 py-2 border border-white text-white text-[14px] tracking-[1.4px] uppercase transition-all duration-500 ease-in-out">
			<span><?php echo esc_html( function_exists( 'vbl__' ) ? vbl__( 'Reservar' ) : 'Reservar' ); ?></span>
			<img src="<?php echo vbl_img( 'seta-branca.svg' ); ?>" alt="" class="w-[10px] h-[10px] transition-transform duration-300 group-hover:rotate-45">
		</a>
		<div class="hidden max-[425px]:flex font-body">
			<?php if ( function_exists( 'vbl_render_language_switcher' ) ) { vbl_render_language_switcher( 'white', true ); } ?>
		</div>
		  
      </div>
    </div>
    <!-- BG + overlays -->
    <img src="<?php echo esc_url( $banner_img ); ?>" alt="" fetchpriority="high" decoding="async" class="absolute inset-0 w-full h-full object-cover">
    <div class="absolute inset-0 mix-blend-multiply" style="background:linear-gradient(to bottom,rgba(0,0,0,0) 25%,rgba(0,0,0,0.65) 100%)"></div>
    <div class="absolute inset-0 mix-blend-multiply" style="background:linear-gradient(to top,rgba(0,0,0,0) 50%,rgba(0,0,0,0.5) 100%)"></div>
    <div class="absolute inset-0 mix-blend-overlay" style="background:linear-gradient(to bottom,rgba(255,255,255,0),#bc945b)"></div>
    <!-- Título -->
    <div class="absolute inset-0 z-10 flex flex-col items-center justify-center px-6 -mt-[110px] sm:-mt-[90px] xl:-mt-[60px]">
      <div class="flex items-center gap-4 mb-6 xl:mb-10" style="text-shadow:0 2px 12px rgba(0,0,0,0.4)">
        <div class="w-10 h-px bg-[#eee8e5] hidden lg:block"></div>
        <span class="font-body text-[12px] xl:text-[14px] tracking-[1.4px] uppercase text-[#eee8e5] font-normal"><?php echo esc_html( $banner_subtitle ); ?></span>
        <div class="w-10 h-px bg-[#eee8e5] hidden lg:block"></div>
      </div>
		<h1 class="font-display text-white text-[28px] leading-[34px] md:text-[48px] md:leading-[54px] lg:text-[64px] lg:leading-[70px] xl:text-[clamp(72px,5.42vw,104px)] xl:leading-[clamp(72px,5.42vw,104px)] uppercase text-center" style="text-shadow:0 4px 20px rgba(0,0,0,0.45),0 1px 6px rgba(0,0,0,0.3)"><span class="text-[#EEE8E5]"><?php echo esc_html( $banner_line1 ); ?></span><?php if ( ! empty( $banner_line2 ) ) : ?><br><span><?php echo esc_html( $banner_line2 ); ?></span><?php endif; ?></h1>
    </div>
    <!-- ====== BARRA PESQUISA / MOTOR DE RESERVAS ====== -->
    <div id="reservas" class="vbl-booking-engine font-body absolute bottom-4 sm:bottom-6 lg:bottom-[56px] xl:bottom-[80px] left-3 right-3 sm:left-6 sm:right-6 lg:left-1/2 lg:right-auto lg:-translate-x-1/2 z-30 w-auto lg:w-[980px] xl:w-[1320px] max-w-[96vw]">
      
      <!-- Barra pesquisa (mobile/tablet) -->
      <div class="font-body flex flex-col border border-white/60 bg-black/40 backdrop-blur-md lg:hidden">
        <div class="grid grid-cols-2">
          <!-- Onde Mobile -->
          <div class="vbl-field-trigger min-w-0 relative flex flex-col justify-center gap-1 px-4 py-3 cursor-pointer" data-target="dropdownWhere">
            <span class="text-[9px] tracking-[1px] uppercase text-white/70"><?php echo esc_html( function_exists( 'vbl__' ) ? vbl__( 'Onde' ) : 'Onde' ); ?></span>
            <span class="text-[12px] tracking-[1.2px] uppercase text-white flex items-center justify-between gap-2 min-w-0">
              <span class="vbl-selected-hotel truncate"><?php echo esc_html( function_exists( 'vbl__' ) ? vbl__( 'todos os hotéis' ) : 'todos os hotéis' ); ?></span>
              <img src="<?php echo vbl_img( 'vector-dropdown-white.svg' ); ?>" alt="" class="w-2 h-1 flex-shrink-0">
            </span>
          </div>
          <!-- Quando Mobile -->
          <div class="vbl-field-trigger min-w-0 relative flex flex-col justify-center gap-1 px-4 py-3 border-l border-white/40 cursor-pointer" data-target="dropdownWhen">
            <span class="text-[9px] tracking-[1px] uppercase text-white/70"><?php echo esc_html( function_exists( 'vbl__' ) ? vbl__( 'Quando' ) : 'Quando' ); ?></span>
            <span class="text-[12px] tracking-[1.2px] uppercase text-white flex items-center justify-between gap-2 min-w-0">
              <span class="vbl-selected-dates truncate"><?php echo esc_html( function_exists( 'vbl__' ) ? vbl__( 'Entrada · Saída' ) : 'Entrada · Saída' ); ?></span>
              <img src="<?php echo vbl_img( 'vector-dropdown-white.svg' ); ?>" alt="" class="w-2 h-1 flex-shrink-0">
            </span>
          </div>
        </div>
        <div class="h-px bg-white/40"></div>
        <div class="grid grid-cols-2">
          <!-- Quem Mobile -->
          <div class="vbl-field-trigger min-w-0 relative flex flex-col justify-center gap-1 px-4 py-3 cursor-pointer" data-target="dropdownWho">
            <span class="text-[9px] tracking-[1px] uppercase text-white/70"><?php echo esc_html( function_exists( 'vbl__' ) ? vbl__( 'Quem' ) : 'Quem' ); ?></span>
            <span class="text-[12px] tracking-[1.2px] uppercase text-white flex items-center justify-between gap-2 min-w-0">
              <span class="vbl-selected-guests truncate"><?php echo esc_html( function_exists( 'vbl__' ) ? vbl__( '2 adultos · 1 quarto' ) : '2 adultos · 1 quarto' ); ?></span>
              <img src="<?php echo vbl_img( 'vector-dropdown-white.svg' ); ?>" alt="" class="w-2 h-1 flex-shrink-0">
            </span>
          </div>
          <!-- Pesquisar Mobile -->
          <button type="button" class="vbl-search-submit flex items-center justify-center gap-4 px-4 py-3 border-l border-white/40 cursor-pointer bg-transparent hover:bg-white/10 transition-colors">
            <span class="text-[12px] tracking-[1.2px] uppercase text-white font-medium"><?php echo esc_html( function_exists( 'vbl__' ) ? vbl__( 'Pesquisar' ) : 'Pesquisar' ); ?></span>
            <img src="<?php echo vbl_img( 'seta-branca.svg' ); ?>" alt="" class="w-[10px] h-[10px]">
          </button>
        </div>
        <div class="h-px bg-white/40"></div>
        <!-- Promoção Mobile -->
        <label class="flex flex-col justify-center gap-1 px-4 py-3 cursor-text">
          <span class="text-[9px] tracking-[1px] uppercase text-white/70"><?php echo esc_html( function_exists( 'vbl__' ) ? vbl__( 'Promoção' ) : 'Promoção' ); ?></span>
          <input type="text" name="promocode" class="vbl-promo-input w-full bg-transparent border-0 p-0 text-[12px] tracking-[1.2px] uppercase text-white placeholder-white/90 focus:outline-none focus:ring-0" placeholder="<?php echo esc_attr( function_exists( 'vbl__' ) ? vbl__( 'Código' ) : 'Código' ); ?>" aria-label="<?php echo esc_attr( function_exists( 'vbl__' ) ? vbl__( 'Código promocional' ) : 'Código promocional' ); ?>" autocomplete="off" maxlength="40">
        </label>
      </div>

      <!-- Barra pesquisa (desktop) — Idêntica à Imagem de Referência -->
      <div class="font-body hidden lg:flex items-stretch border border-white/60 h-[62px] xl:h-[66px] bg-transparent backdrop-blur-[2px]">
        <!-- Onde Desktop -->
        <div class="vbl-field-trigger flex-1 min-w-0 flex flex-col justify-center gap-1.5 px-4 xl:px-10 2xl:px-12 cursor-pointer hover:bg-white/5 transition-colors relative" data-target="dropdownWhere">
          <span class="text-[10px] tracking-[1px] uppercase text-white/70"><?php echo esc_html( function_exists( 'vbl__' ) ? vbl__( 'Onde' ) : 'Onde' ); ?></span>
          <span class="text-[12px] xl:text-[14px] tracking-[1.1px] xl:tracking-[1.4px] uppercase text-white flex items-center justify-between gap-2 xl:gap-3 whitespace-nowrap">
            <span class="vbl-selected-hotel truncate"><?php echo esc_html( function_exists( 'vbl__' ) ? vbl__( 'todos os hotéis' ) : 'todos os hotéis' ); ?></span>
            <img src="<?php echo vbl_img( 'vector-dropdown-white.svg' ); ?>" alt="" class="w-2 h-1 flex-shrink-0">
          </span>
        </div>
        
        <div class="w-px h-8 bg-white/40 self-center flex-shrink-0"></div>
        
        <!-- Quando Desktop -->
        <div class="vbl-field-trigger flex-1 min-w-0 flex flex-col justify-center gap-1.5 px-4 xl:px-10 2xl:px-12 cursor-pointer hover:bg-white/5 transition-colors relative" data-target="dropdownWhen">
          <span class="text-[10px] tracking-[1px] uppercase text-white/70"><?php echo esc_html( function_exists( 'vbl__' ) ? vbl__( 'Quando' ) : 'Quando' ); ?></span>
          <span class="text-[12px] xl:text-[14px] tracking-[1.1px] xl:tracking-[1.4px] uppercase text-white flex items-center justify-between gap-2 xl:gap-3 whitespace-nowrap">
            <span class="vbl-selected-dates truncate"><?php echo esc_html( function_exists( 'vbl__' ) ? vbl__( 'Entrada · Saída' ) : 'Entrada · Saída' ); ?></span>
            <img src="<?php echo vbl_img( 'vector-dropdown-white.svg' ); ?>" alt="" class="w-2 h-1 flex-shrink-0">
          </span>
        </div>
        
        <div class="w-px h-8 bg-white/40 self-center flex-shrink-0"></div>
        
        <!-- Quem Desktop -->
        <div class="vbl-field-trigger flex-1 min-w-0 flex flex-col justify-center gap-1.5 px-4 xl:px-10 2xl:px-12 cursor-pointer hover:bg-white/5 transition-colors relative" data-target="dropdownWho">
          <span class="text-[10px] tracking-[1px] uppercase text-white/70"><?php echo esc_html( function_exists( 'vbl__' ) ? vbl__( 'Quem' ) : 'Quem' ); ?></span>
          <span class="text-[12px] xl:text-[14px] tracking-[1.1px] xl:tracking-[1.4px] uppercase text-white flex items-center justify-between gap-2 xl:gap-3 whitespace-nowrap">
            <span class="vbl-selected-guests truncate"><?php echo esc_html( function_exists( 'vbl__' ) ? vbl__( '2 adultos · 1 quarto' ) : '2 adultos · 1 quarto' ); ?></span>
            <img src="<?php echo vbl_img( 'vector-dropdown-white.svg' ); ?>" alt="" class="w-2 h-1 flex-shrink-0">
          </span>
        </div>
        
        <div class="w-px h-8 bg-white/40 self-center flex-shrink-0"></div>
        
        <!-- Promoção Desktop -->
        <label class="flex-1 min-w-0 flex flex-col justify-center gap-1.5 px-4 xl:px-10 2xl:px-12 cursor-text hover:bg-white/5 transition-colors">
          <span class="text-[10px] tracking-[1px] uppercase text-white/70"><?php echo esc_html( function_exists( 'vbl__' ) ? vbl__( 'Promoção' ) : 'Promoção' ); ?></span>
          <input type="text" name="promocode" class="vbl-promo-input w-full bg-transparent border-0 p-0 text-[12px] xl:text-[14px] tracking-[1.1px] xl:tracking-[1.4px] uppercase text-white placeholder-white/90 focus:outline-none focus:ring-0" placeholder="<?php echo esc_attr( function_exists( 'vbl__' ) ? vbl__( 'Código' ) : 'Código' ); ?>" aria-label="<?php echo esc_attr( function_exists( 'vbl__' ) ? vbl__( 'Código promocional' ) : 'Código promocional' ); ?>" autocomplete="off" maxlength="40">
        </label>
        
        <div class="w-px h-8 bg-white/40 self-center flex-shrink-0"></div>
        
        <!-- Pesquisar Desktop -->
        <button type="button" class="vbl-search-submit group flex-1 max-w-[180px] xl:max-w-[280px] flex items-center justify-between px-5 xl:px-10 2xl:px-12 cursor-pointer bg-transparent hover:bg-white/10 transition-all duration-300">
          <span class="text-[12px] xl:text-[14px] tracking-[1.1px] xl:tracking-[1.4px] uppercase text-white font-medium whitespace-nowrap"><?php echo esc_html( function_exists( 'vbl__' ) ? vbl__( 'Pesquisar' ) : 'Pesquisar' ); ?></span>
          <img src="<?php echo vbl_img( 'seta-branca.svg' ); ?>" alt="" class="w-[10px] h-[10px] transition-transform duration-300 group-hover:rotate-45">
        </button>
      </div>

      <!-- ====== DROPDOWNS POPUPS ====== -->
      <!-- 1. Dropdown Onde -->
      <div id="vblDropdownWhere" class="vbl-popup-where vbl-booking-popup font-body hidden absolute bottom-[calc(100%+12px)] left-0 w-full sm:w-[380px] bg-black/60 backdrop-blur-md border border-white/60 shadow-[0_20px_50px_rgba(0,0,0,0.5)] p-5 text-white z-50 rounded-none">
        <div class="flex items-center justify-between mb-3 pb-2 border-b border-white/20">
          <span class="text-[11px] uppercase tracking-[1px] text-white/70 font-medium"><?php echo esc_html( function_exists( 'vbl__' ) ? vbl__( 'Selecione o Hotel / Destino' ) : 'Selecione o Hotel / Destino' ); ?></span>
          <button type="button" class="vbl-close-popup text-white/60 hover:text-white text-lg leading-none cursor-pointer" aria-label="<?php echo esc_attr( function_exists( 'vbl__' ) ? vbl__( 'Fechar' ) : 'Fechar' ); ?>">&times;</button>
        </div>
        <div class="flex flex-col gap-1 max-h-[260px] overflow-y-auto">
          <?php
          $vbl_hotel_opts = array(
              array( 'name' => 'todos os hotéis',                        'label' => function_exists( 'vbl__' ) ? vbl__( 'Todos os Hotéis' ) : 'Todos os Hotéis', 'sub' => 'Porto Santo & Madeira', 'selector' => '27540', 'id' => '',          'ids' => '100377468,100379257,100380388,100377467,100377609' ),
              array( 'name' => 'Vila Baleira Funchal',                   'label' => 'Vila Baleira Funchal',                  'sub' => 'Funchal',               'selector' => '23741', 'id' => '100377468', 'ids' => '' ),
              array( 'name' => 'Vila Baleira Residence',                 'label' => 'Vila Baleira Residence',                'sub' => '',                      'selector' => '65914', 'id' => '100380388', 'ids' => '' ),
              array( 'name' => 'Vila Baleira Porto Santo All Inclusive', 'label' => 'Vila Baleira Porto Santo All Inclusive','sub' => 'Porto Santo',          'selector' => '23740', 'id' => '100377467', 'ids' => '' ),
              array( 'name' => 'Vila Baleira Village',                   'label' => 'Vila Baleira Village',                  'sub' => 'Porto Santo',           'selector' => '51045', 'id' => '100379257', 'ids' => '' ),
              array( 'name' => 'Vila Baleira Suites',                    'label' => 'Vila Baleira Suites',                   'sub' => 'Porto Santo',           'selector' => '27567', 'id' => '100377609', 'ids' => '' ),
          );
          foreach ( $vbl_hotel_opts as $i => $opt ) :
          ?>
          <button type="button" class="vbl-hotel-opt text-left px-3 py-2.5 text-[13px] tracking-[1.2px] uppercase hover:bg-white/10 transition-colors text-white font-normal flex items-center justify-between gap-3 cursor-pointer" data-hotel-name="<?php echo esc_attr( $opt['name'] ); ?>" data-chain-id="501671" data-chain-selector="<?php echo esc_attr( $opt['selector'] ); ?>" data-hotel-id="<?php echo esc_attr( $opt['id'] ); ?>" data-hotel-ids="<?php echo esc_attr( $opt['ids'] ); ?>">
            <span><?php echo esc_html( $opt['label'] ); ?></span>
            <?php if ( $opt['sub'] ) : ?>
            <span class="text-[10px] text-white/60 whitespace-nowrap"><?php echo esc_html( $opt['sub'] ); ?></span>
            <?php endif; ?>
          </button>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- 2. Dropdown Quando (Datas) -->
      <div id="vblDropdownWhen" class="vbl-popup-when vbl-booking-popup font-body hidden absolute bottom-[calc(100%+12px)] left-0 lg:left-[24%] w-full sm:w-[400px] bg-black/60 backdrop-blur-md border border-white/60 shadow-[0_20px_50px_rgba(0,0,0,0.5)] p-5 text-white z-50 rounded-none">
        <div class="flex items-center justify-between mb-4 pb-2 border-b border-white/20">
          <span class="text-[11px] uppercase tracking-[1px] text-white/70 font-medium"><?php echo esc_html( function_exists( 'vbl__' ) ? vbl__( 'Selecione as Datas da Estadia' ) : 'Selecione as Datas da Estadia' ); ?></span>
          <button type="button" class="vbl-close-popup text-white/60 hover:text-white text-lg leading-none cursor-pointer" aria-label="<?php echo esc_attr( function_exists( 'vbl__' ) ? vbl__( 'Fechar' ) : 'Fechar' ); ?>">&times;</button>
        </div>
        <div class="grid grid-cols-2 gap-3 mb-4">
          <div class="flex flex-col gap-1.5">
            <label for="vblCheckinInput" class="text-[10px] uppercase tracking-[1px] text-white/70"><?php echo esc_html( function_exists( 'vbl__' ) ? vbl__( 'Check-in (Entrada)' ) : 'Check-in (Entrada)' ); ?></label>
            <input type="date" id="vblCheckinInput" class="vbl-checkin-input bg-white/5 border border-white/40 text-white text-[13px] px-3 py-2 rounded-none outline-none focus:border-white focus:bg-white/10 transition-colors w-full cursor-pointer [color-scheme:dark]">
          </div>
          <div class="flex flex-col gap-1.5">
            <label for="vblCheckoutInput" class="text-[10px] uppercase tracking-[1px] text-white/70"><?php echo esc_html( function_exists( 'vbl__' ) ? vbl__( 'Check-out (Saída)' ) : 'Check-out (Saída)' ); ?></label>
            <input type="date" id="vblCheckoutInput" class="vbl-checkout-input bg-white/5 border border-white/40 text-white text-[13px] px-3 py-2 rounded-none outline-none focus:border-white focus:bg-white/10 transition-colors w-full cursor-pointer [color-scheme:dark]">
          </div>
        </div>
        <div class="flex items-center justify-between pt-3 border-t border-white/20">
          <span id="vblNightsCount" class="vbl-nights-count text-[11px] uppercase tracking-[1px] text-white/90 font-medium"><?php echo esc_html( function_exists( 'vbl__' ) ? vbl__( '2 Noites' ) : '2 Noites' ); ?></span>
          <button type="button" id="vblConfirmDates" class="vbl-confirm-dates px-5 py-2 border border-white text-white bg-transparent hover:bg-white/20 text-[11px] uppercase tracking-[1.2px] font-medium transition-colors cursor-pointer"><?php echo esc_html( function_exists( 'vbl__' ) ? vbl__( 'Confirmar' ) : 'Confirmar' ); ?></button>
        </div>
      </div>

      <!-- 3. Dropdown Quem (Hóspedes & Quartos) -->
      <div id="vblDropdownWho" class="vbl-popup-who vbl-booking-popup font-body hidden absolute bottom-[calc(100%+12px)] left-0 lg:left-[48%] w-full sm:w-[360px] bg-black/60 backdrop-blur-md border border-white/60 shadow-[0_20px_50px_rgba(0,0,0,0.5)] p-5 text-white z-50 rounded-none">
        <div class="flex items-center justify-between mb-4 pb-2 border-b border-white/20">
          <span class="text-[11px] uppercase tracking-[1px] text-white/70 font-medium"><?php echo esc_html( function_exists( 'vbl__' ) ? vbl__( 'Hóspedes e Quartos' ) : 'Hóspedes e Quartos' ); ?></span>
          <button type="button" class="vbl-close-popup text-white/60 hover:text-white text-lg leading-none cursor-pointer" aria-label="<?php echo esc_attr( function_exists( 'vbl__' ) ? vbl__( 'Fechar' ) : 'Fechar' ); ?>">&times;</button>
        </div>
        <div class="flex flex-col gap-4 mb-5">
          <!-- Adultos -->
          <div class="flex items-center justify-between">
            <div>
              <div class="text-[13px] uppercase tracking-[1px] font-medium"><?php echo esc_html( function_exists( 'vbl__' ) ? vbl__( 'Adultos' ) : 'Adultos' ); ?></div>
              <div class="text-[10px] text-white/60"><?php echo esc_html( function_exists( 'vbl__' ) ? vbl__( 'Idade 12+ anos' ) : 'Idade 12+ anos' ); ?></div>
            </div>
            <div class="flex items-center gap-3">
              <button type="button" class="vbl-counter-btn w-8 h-8 rounded-none border border-white/40 hover:border-white hover:bg-white/15 flex items-center justify-center text-white text-base transition-colors cursor-pointer select-none" data-action="dec" data-target="adults">−</button>
              <span id="vblCountAdults" class="vbl-count-adults w-6 text-center text-[15px] font-medium">2</span>
              <button type="button" class="vbl-counter-btn w-8 h-8 rounded-none border border-white/40 hover:border-white hover:bg-white/15 flex items-center justify-center text-white text-base transition-colors cursor-pointer select-none" data-action="inc" data-target="adults">+</button>
            </div>
          </div>
          <!-- Crianças -->
          <div class="flex items-center justify-between">
            <div>
              <div class="text-[13px] uppercase tracking-[1px] font-medium"><?php echo esc_html( function_exists( 'vbl__' ) ? vbl__( 'Crianças' ) : 'Crianças' ); ?></div>
              <div class="text-[10px] text-white/60"><?php echo esc_html( function_exists( 'vbl__' ) ? vbl__( '0 aos 11 anos' ) : '0 aos 11 anos' ); ?></div>
            </div>
            <div class="flex items-center gap-3">
              <button type="button" class="vbl-counter-btn w-8 h-8 rounded-none border border-white/40 hover:border-white hover:bg-white/15 flex items-center justify-center text-white text-base transition-colors cursor-pointer select-none" data-action="dec" data-target="children">−</button>
              <span id="vblCountChildren" class="vbl-count-children w-6 text-center text-[15px] font-medium">0</span>
              <button type="button" class="vbl-counter-btn w-8 h-8 rounded-none border border-white/40 hover:border-white hover:bg-white/15 flex items-center justify-center text-white text-base transition-colors cursor-pointer select-none" data-action="inc" data-target="children">+</button>
            </div>
          </div>
          <!-- Quartos -->
          <div class="flex items-center justify-between">
            <div>
              <div class="text-[13px] uppercase tracking-[1px] font-medium"><?php echo esc_html( function_exists( 'vbl__' ) ? vbl__( 'Quartos' ) : 'Quartos' ); ?></div>
              <div class="text-[10px] text-white/60"><?php echo esc_html( function_exists( 'vbl__' ) ? vbl__( 'Quantidade' ) : 'Quantidade' ); ?></div>
            </div>
            <div class="flex items-center gap-3">
              <button type="button" class="vbl-counter-btn w-8 h-8 rounded-none border border-white/40 hover:border-white hover:bg-white/15 flex items-center justify-center text-white text-base transition-colors cursor-pointer select-none" data-action="dec" data-target="rooms">−</button>
              <span id="vblCountRooms" class="vbl-count-rooms w-6 text-center text-[15px] font-medium">1</span>
              <button type="button" class="vbl-counter-btn w-8 h-8 rounded-none border border-white/40 hover:border-white hover:bg-white/15 flex items-center justify-center text-white text-base transition-colors cursor-pointer select-none" data-action="inc" data-target="rooms">+</button>
            </div>
          </div>
        </div>
        <div class="flex justify-end pt-3 border-t border-white/20">
          <button type="button" id="vblConfirmWho" class="vbl-confirm-who px-5 py-2 border border-white text-white bg-transparent hover:bg-white/20 text-[11px] uppercase tracking-[1.2px] font-medium transition-colors cursor-pointer"><?php echo esc_html( function_exists( 'vbl__' ) ? vbl__( 'Confirmar' ) : 'Confirmar' ); ?></button>
        </div>
        </div>
      </div>

    </div>
  </section>

  <!-- ====== SOBRE ====== -->
  <section class="max-w-[1920px] mx-auto px-6 md:px-10 lg:px-[clamp(48px,8.33vw,160px)] py-16 lg:py-[clamp(64px,5.2vw,100px)]">
    <!-- Mobile -->
    <div class="flex flex-col gap-10 lg:hidden">
      <img src="<?php echo esc_url( $sobre_img ); ?>" alt="Vila Baleira" loading="lazy" decoding="async" class="w-full object-cover">
      <div class="flex flex-col gap-6">
        <div class="flex items-center gap-4">
          <div class="w-10 h-px bg-[#BC945B] flex-shrink-0"></div>
          <span class="font-body text-[14px] tracking-[1.4px] uppercase text-[#0d5257]"><?php echo esc_html( $sobre_subtitle ); ?></span>
        </div>
        <h2 class="font-display text-[36px] leading-[40px] md:text-[64px] md:leading-[68px] text-[#0d5257] uppercase"><?php echo wp_kses_post( $sobre_title ); ?></h2>
        
		<div class="flex flex-col gap-6 md:gap-8 max-w-[480px] w-full">
			<p class="font-body font-light text-[16px] leading-[24px]"><?php echo esc_html( $sobre_text ); ?></p>
			<a href="<?php echo esc_url( function_exists( 'vbl_resolve_url' ) ? vbl_resolve_url( $sobre_link ) : home_url( $sobre_link ) ); ?>" class="inline-flex items-center gap-16 px-4 py-2 border-t border-b border-[#bc945b] text-[#bc945b] text-[14px] tracking-[1.4px] uppercase self-start"><span class="font-body"><?php echo esc_html( function_exists( 'vbl__' ) ? vbl__( 'Descobrir' ) : 'Descobrir' ); ?></span><img src="<?php echo vbl_img( 'seta-dourada.svg' ); ?>" alt="" class="w-[10px] h-[10px]"></a>
		</div>
		  
      </div>
    </div>
    <!-- Desktop -->
    <div class="hidden lg:flex relative items-stretch min-h-[460px] xl:min-h-[600px]" style="aspect-ratio: 1600/720;">
      <div class="w-[40.8%] flex-shrink-0 relative">
        <img src="<?php echo esc_url( $sobre_img ); ?>" alt="Vila Baleira" loading="lazy" decoding="async" class="w-full h-full object-cover">
      </div>
      <div class="w-[59.2%] pl-[5%] flex flex-col justify-center gap-6 xl:gap-12 py-6 xl:py-8">
        <div class="flex flex-col gap-4 xl:gap-[24px] max-w-full">
          <div class="flex items-center gap-4">
            <div class="w-10 h-px bg-[#BC945B] flex-shrink-0"></div>
            <span class="font-body text-[12px] xl:text-[14px] tracking-[1.4px] uppercase text-[#0d5257]"><?php echo esc_html( $sobre_subtitle ); ?></span>
          </div>
          <h2 class="font-display text-[clamp(40px,4.2vw,88px)] leading-[1.06] text-[#0d5257] uppercase break-words"><?php echo wp_kses_post( $sobre_title ); ?></h2>
        </div>
        <div class="pl-[6%] xl:pl-[8.5%] max-w-[540px] flex flex-col gap-6 xl:gap-[40px]">
          <p class="font-body font-light text-[clamp(14px,1.05vw,16px)] leading-[1.5]"><?php echo esc_html( $sobre_text ); ?></p>
          <a href="<?php echo esc_url( function_exists( 'vbl_resolve_url' ) ? vbl_resolve_url( $sobre_link ) : home_url( $sobre_link ) ); ?>" class="group vbl-btn font-body inline-flex items-center gap-10 xl:gap-16 px-4 py-2 border-t border-b border-[#bc945b] text-[#bc945b] text-[13px] xl:text-[14px] tracking-[1.4px] uppercase self-start transition-all duration-500 ease-in-out">
			<span><?php echo esc_html( function_exists( 'vbl__' ) ? vbl__( 'Descobrir' ) : 'Descobrir' ); ?></span>
			<svg class="w-[10px] h-[10px] transition-transform duration-300 group-hover:rotate-45 fill-none" viewBox="0 0 11 11" fill="none">
				<path d="M10.8535 10.5H9.85352V1.70703L0.707031 10.8535L0 10.1465L9.14648 1H0.353516V0H10.3535C10.6297 0 10.8535 0.223858 10.8535 0.5V10.5Z" fill="currentColor"/>
			</svg>
		</a>
        </div>
      </div>
      <img src="<?php echo vbl_img( 'concha.svg' ); ?>" alt="" class="absolute left-[35.7%] top-[72.2%] w-[10.4%] h-auto pointer-events-none">
    </div>
  </section>

  <!-- ====== FRASE 1 ====== -->
  <!-- Mobile -->
  <section class="relative w-full h-[50vh] md:h-[65vh] overflow-hidden lg:hidden">
    <img src="<?php echo esc_url( $frase1_bg ); ?>" alt="" loading="lazy" decoding="async" class="absolute inset-0 w-full h-full object-cover">
    <div class="absolute inset-0" style="background:rgba(29,29,27,0.2);mix-blend-mode:multiply"></div>
    <div class="relative z-10 flex items-center justify-center h-full px-6">
      <div class="flex flex-col items-center text-center">
        <p class="font-display text-[28px] leading-[36px] md:text-[48px] md:leading-[58px] text-white uppercase"><?php echo esc_html( $frase1_line1 ); ?></p>
        <p class="font-display text-[28px] leading-[36px] md:text-[48px] md:leading-[58px] text-white uppercase italic"><?php echo esc_html( $frase1_line2 ); ?></p>
        <p class="font-display text-[28px] leading-[36px] md:text-[48px] md:leading-[58px] text-white uppercase"><?php echo esc_html( $frase1_line3 ); ?></p>
      </div>
    </div>
  </section>
  <!-- Desktop -->
  

	<section class="relative w-full overflow-hidden hidden lg:block min-h-[420px]" style="aspect-ratio: 1920/787;">
		<img src="<?php echo esc_url( $frase1_bg ); ?>" alt="" class="absolute inset-0 w-full h-full object-cover">
		<div class="absolute inset-0" style="background:rgba(29,29,27,0.2);mix-blend-mode:multiply"></div>

		<!-- Contentor Centrado -->
		<div class="absolute inset-0 flex flex-col justify-center items-center text-center">
			<div class="flex flex-col gap-[1vw]">
				<p class="font-display text-[clamp(44px,4.5vw,100px)] leading-none text-white uppercase whitespace-nowrap mr-[10%]">
					<?php echo esc_html( $frase1_line1 ); ?>
				</p>
				<p class="font-display self-end text-[clamp(44px,4.5vw,100px)] leading-none text-white uppercase italic whitespace-nowrap ml-[15%]">
					<?php echo esc_html( $frase1_line2 ); ?>
				</p>
				<p class="font-display self-end text-[clamp(44px,4.5vw,100px)] leading-none text-white uppercase whitespace-nowrap">
					<?php echo esc_html( $frase1_line3 ); ?>
				</p>
			</div>
		</div>
	</section>


  <!-- ====== HOTÉIS — DINÂMICO ====== -->
  <section id="hoteis-section" class="max-w-[1920px] mx-auto px-6 md:px-[clamp(56px,8.33vw,160px)] py-16 lg:py-[clamp(64px,5.2vw,100px)]">
    <!-- Mobile (<768px) -->
    <div class="flex flex-col gap-6 md:hidden">
      <div class="flex items-center gap-4">
        <div class="w-10 h-px bg-[#BC945B] flex-shrink-0"></div>
        <span class="font-body text-[14px] tracking-[1.4px] uppercase text-[#0d5257]"><?php echo esc_html( $hoteis_subtitle ); ?></span>
      </div>
      <h2 class="font-display text-[48px] leading-[52px] text-[#0d5257] uppercase transition-opacity duration-300" id="mobileHotelTitle"><?php echo esc_html( $h_first['title'] ); ?></h2>
      <p class="font-body font-light text-[16px] leading-[24px] transition-opacity duration-300" id="mobileHotelText"><?php echo esc_html( $h_first['text'] ); ?></p>
      <div class="relative overflow-hidden aspect-[4/3] w-full" id="hotelSliderMobile">
        <?php foreach ( $hoteis_lista as $index => $item ) : ?>
        <img src="<?php echo esc_url( $item['img_big'] ); ?>" alt="" loading="lazy" decoding="async" class="absolute inset-0 w-full h-full object-cover transition-all duration-500 ease-in-out" data-slide="<?php echo $index; ?>" style="transform:translateX(<?php echo $index === 0 ? '0' : '100%'; ?>)">
        <?php endforeach; ?>
        <button class="absolute left-3 top-1/2 -translate-y-1/2 w-10 h-10 border border-[#bc945b] bg-white/80 backdrop-blur-sm flex items-center justify-center z-10" data-dir="prev" aria-label="<?php echo esc_attr( function_exists( 'vbl__' ) ? vbl__( 'Anterior' ) : 'Anterior' ); ?>"><img src="<?php echo vbl_img( 'arrow-left.svg' ); ?>" alt="" class="w-5 h-5"></button>
        <button class="absolute right-3 top-1/2 -translate-y-1/2 w-10 h-10 border border-[#bc945b] bg-white/80 backdrop-blur-sm flex items-center justify-center z-10" data-dir="next" aria-label="<?php echo esc_attr( function_exists( 'vbl__' ) ? vbl__( 'Seguinte' ) : 'Seguinte' ); ?>"><img src="<?php echo vbl_img( 'arrow-right.svg' ); ?>" alt="" class="w-5 h-5"></button>
      </div>
      <a href="<?php echo esc_url( function_exists( 'vbl_resolve_url' ) ? vbl_resolve_url( $h_first['link'] ) : home_url( $h_first['link'] ) ); ?>" class="font-body inline-flex items-center gap-16 px-4 py-2 border-t border-b border-[#bc945b] text-[#bc945b] text-[14px] tracking-[1.4px] uppercase self-start transition-opacity duration-300" id="mobileHotelLink"><span><?php echo esc_html( function_exists( 'vbl__' ) ? vbl__( 'Conhecer' ) : 'Conhecer' ); ?></span><img src="<?php echo vbl_img( 'seta-dourada.svg' ); ?>" alt="" class="w-[10px] h-[10px]"></a>
    </div>
    <!-- Tablet / Laptop / Desktop (>=768px) — mantém layout horizontal proporcional -->
    <div class="hidden md:flex md:justify-between relative" id="hotelSliderDesktop">
      <div class="w-[44%] xl:w-[40%] flex flex-col flex-shrink-0">
        <div class="flex items-center gap-3 lg:gap-4">
          <div class="w-8 lg:w-10 h-px bg-[#BC945B] flex-shrink-0"></div>
          <span class="font-body text-[12px] lg:text-[14px] tracking-[1.4px] uppercase text-[#0d5257]"><?php echo esc_html( $hoteis_subtitle ); ?></span>
        </div>
        <h2 class="font-display text-[clamp(34px,4.5vw,88px)] leading-[1.06] text-[#0d5257] uppercase break-words mt-3 lg:mt-[22px] transition-opacity duration-300 relative z-10" id="desktopHotelTitle"><?php echo esc_html( $h_first['title'] ); ?></h2>
        <p class="font-body font-light text-[clamp(13px,1.05vw,16px)] leading-[1.5] ml-[8%] lg:ml-[12%] mt-[clamp(12px,1.8vw,40px)] max-w-[520px] transition-opacity duration-300" id="desktopHotelText"><?php echo esc_html( $h_first['text'] ); ?></p>
        <div class="relative flex-1 min-h-[120px] lg:min-h-[160px] mt-4 lg:mt-6 ml-[8%] lg:ml-[12%] w-[84%] lg:w-[80%] will-change-[opacity]" id="hotelSmallSlot">
          <?php $small_start_idx = count($hoteis_lista) > 1 ? 1 : 0; ?>
          <?php foreach ( $hoteis_lista as $index => $item ) : ?>
          <img src="<?php echo esc_url( $item['img_small'] ); ?>" alt="" loading="lazy" decoding="async" class="absolute inset-0 w-full h-full object-cover transition-opacity duration-500 ease-in-out" style="opacity:<?php echo $index === $small_start_idx ? '0.25' : '0'; ?>;">
          <?php endforeach; ?>
          <!-- Seta Esquerda ancorada à imagem pequena -->
          <button class="vbl-arrow-btn absolute top-1/2 z-10" style="left:calc(clamp(44px, 4vw, 64px) * -0.5); transform:translateY(-50%);" onclick="hotelSwap('prev')" aria-label="<?php echo esc_attr( function_exists( 'vbl__' ) ? vbl__( 'Anterior' ) : 'Anterior' ); ?>"><img src="<?php echo vbl_img( 'arrow-left.svg' ); ?>" alt=""></button>
        </div>
        <div class="ml-[8%] lg:ml-[12%] w-[84%] lg:w-[80%] flex justify-end mt-4 lg:mt-6">
          <a href="<?php echo esc_url( function_exists( 'vbl_resolve_url' ) ? vbl_resolve_url( $h_first['link'] ) : home_url( $h_first['link'] ) ); ?>" class="group vbl-btn font-body inline-flex items-center gap-8 lg:gap-16 px-4 py-2 border-t border-b border-[#bc945b] text-[#bc945b] text-[12px] lg:text-[14px] tracking-[1.4px] uppercase transition-all duration-500 ease-in-out" id="desktopHotelLink">
			  <span><?php echo esc_html( function_exists( 'vbl__' ) ? vbl__( 'Conhecer' ) : 'Conhecer' ); ?></span>
			  <svg class="w-[10px] h-[10px] transition-transform duration-300 group-hover:rotate-45 fill-none" viewBox="0 0 11 11" fill="none">
				<path d="M10.8535 10.5H9.85352V1.70703L0.707031 10.8535L0 10.1465L9.14648 1H0.353516V0H10.3535C10.6297 0 10.8535 0.223858 10.8535 0.5V10.5Z" fill="currentColor"/>
			</svg>
		  </a>
        </div>
      </div>
      <div class="w-[50%] flex-shrink-0 pt-[2%]">
        <div class="relative w-full aspect-[4/5] lg:aspect-square will-change-[opacity]" id="hotelBigSlot">
          <?php foreach ( $hoteis_lista as $index => $item ) : ?>
          <img src="<?php echo esc_url( $item['img_big'] ); ?>" alt="" loading="lazy" decoding="async" class="absolute inset-0 w-full h-full object-cover transition-opacity duration-500 ease-in-out" style="opacity:<?php echo $index === 0 ? '1' : '0'; ?>;">
          <?php endforeach; ?>
          <!-- Seta Direita proporcional: 25% dentro da imagem, 75% fora -->
          <button class="vbl-arrow-btn absolute top-1/2 z-10" style="right:calc(clamp(44px, 4vw, 64px) * -0.75); transform:translateY(-50%);" onclick="hotelSwap('next')" aria-label="<?php echo esc_attr( function_exists( 'vbl__' ) ? vbl__( 'Seguinte' ) : 'Seguinte' ); ?>"><img src="<?php echo vbl_img( 'arrow-right.svg' ); ?>" alt=""></button>
        </div>
      </div>

      <!-- Hoteis Data Payload -->
      <script type="application/json" id="vbl-hoteis-data">
        <?php echo json_encode( $hoteis_lista ); ?>
      </script>
    </div>
  </section>

  <!-- ====== ILHAS ====== -->
  <!-- Mobile -->
  <section class="max-w-[1920px] mx-auto px-6 md:px-10 py-16 lg:hidden">
    <div class="flex flex-col gap-6">
      <div class="flex items-center gap-4">
        <div class="w-10 h-px bg-[#BC945B] flex-shrink-0"></div>
        <span class="font-body text-[14px] tracking-[1.4px] uppercase text-[#0d5257]"><?php echo esc_html( $ilhas_subtitle ); ?></span>
      </div>
      <h2 class="font-display text-[40px] leading-[44px] md:text-[72px] md:leading-[76px] text-[#0d5257] uppercase"><?php echo wp_kses_post( $ilhas_title ); ?></h2>
      <img src="<?php echo esc_url( $ilhas_img_main ); ?>" alt="" class="w-full aspect-[800/720] object-cover">
      <div class="grid grid-cols-2 gap-4">
        <img src="<?php echo esc_url( $ilhas_img_left ); ?>" alt="" class="w-full aspect-[416/480] object-cover">
        <div class="flex flex-col gap-4">
          <img src="<?php echo esc_url( $ilhas_img_top ); ?>" alt="" class="w-full aspect-[432/240] object-cover">
          <img src="<?php echo esc_url( $ilhas_img_bottom ); ?>" alt="" class="w-full aspect-[432/240] object-cover">
        </div>
      </div>
      <p class="font-body font-light text-[16px] leading-[24px]"><?php echo esc_html( $ilhas_text ); ?></p>
      <a href="<?php echo esc_url( function_exists( 'vbl_resolve_url' ) ? vbl_resolve_url( $ilhas_link ) : $ilhas_link ); ?>" class="font-body inline-flex items-center gap-16 px-4 py-2 border-t border-b border-[#bc945b] text-[#bc945b] text-[14px] tracking-[1.4px] uppercase self-start">
		  <span><?php echo esc_html( function_exists( 'vbl__' ) ? vbl__( 'Descobrir' ) : 'Descobrir' ); ?></span>
		  <img src="<?php echo vbl_img( 'seta-dourada.svg' ); ?>" alt="" class="w-[10px] h-[10px]">
	  </a>
    </div>
  </section>
  <!-- Desktop -->
  <section class="hidden lg:block max-w-[1920px] mx-auto relative overflow-hidden" style="aspect-ratio: 1920/1045; min-height: 620px;">
    <div class="absolute right-[8.3%] top-0 flex items-center gap-4 z-10">
      <div class="w-10 h-px bg-[#BC945B] flex-shrink-0"></div>
      <span class="font-body text-[12px] xl:text-[14px] tracking-[1.4px] uppercase text-[#0d5257]"><?php echo esc_html( $ilhas_subtitle ); ?></span>
    </div>
    <div class="absolute left-[8.3%] right-[8.3%] top-[3.3%] text-right z-10">
      <h2 class="font-display text-[clamp(44px,4.5vw,92px)] leading-[1.06] text-[#0d5257] uppercase break-words"><?php echo wp_kses_post( $ilhas_title ); ?></h2>
    </div>
    <img src="<?php echo vbl_img( 'estrela.svg' ); ?>" alt="" class="absolute left-[10.4%] top-[19.6%] w-[13.2%] h-auto pointer-events-none z-10">
    <img src="<?php echo esc_url( $ilhas_img_left ); ?>" alt="" loading="lazy" decoding="async" class="absolute left-0 top-[40.7%] w-[21.7%] aspect-[416/480] object-cover">
    <img src="<?php echo esc_url( $ilhas_img_main ); ?>" alt="" loading="lazy" decoding="async" class="absolute left-[22.5%] top-[31.1%] w-[41.7%] aspect-[800/720] object-cover">
    <div class="absolute left-[65%] top-[24%] xl:top-[26.6%] w-[29%] xl:w-[27%] flex flex-col z-10">
      <div class="flex flex-col gap-5 xl:gap-10 ml-[10%] xl:ml-[20%] max-w-[368px]">
        <p class="font-body font-light text-[clamp(13px,1.05vw,16px)] leading-[1.5]"><?php echo esc_html( $ilhas_text ); ?></p>
        
		  <div class="w-[80%] flex justify-start">
			  <a href="<?php echo esc_url( function_exists( 'vbl_resolve_url' ) ? vbl_resolve_url( $ilhas_link ) : $ilhas_link ); ?>" class="group vbl-btn font-body inline-flex items-center gap-10 xl:gap-16 px-4 py-2 border-t border-b border-[#bc945b] text-[#bc945b] text-[13px] xl:text-[14px] tracking-[1.4px] uppercase transition-all duration-500 ease-in-out">
				  <span><?php echo esc_html( function_exists( 'vbl__' ) ? vbl__( 'Descobrir' ) : 'Descobrir' ); ?></span>
				  <svg class="w-[10px] h-[10px] transition-transform duration-300 group-hover:rotate-45 fill-none" viewBox="0 0 11 11" fill="none">
					  <path d="M10.8535 10.5H9.85352V1.70703L0.707031 10.8535L0 10.1465L9.14648 1H0.353516V0H10.3535C10.6297 0 10.8535 0.223858 10.8535 0.5V10.5Z" fill="currentColor"/>
				  </svg>
			  </a>
		  </div>
		
      </div>
      <img src="<?php echo esc_url( $ilhas_img_top ); ?>" alt="" loading="lazy" decoding="async" class="w-[83%] aspect-[432/240] object-cover mt-5 xl:mt-8">
      <img src="<?php echo esc_url( $ilhas_img_bottom ); ?>" alt="" loading="lazy" decoding="async" class="w-[83%] aspect-[432/240] object-cover mt-3 xl:mt-4">
    </div>
  </section>

  <!-- ====== NOTÍCIAS ====== -->
  <?php get_template_part( 'template-parts/section', 'noticias' ); ?>

  <!-- ====== FRASE 2 ====== -->
  <!-- Mobile -->
  <section class="relative w-full bg-[#eee8e5] overflow-hidden py-16 px-6 md:px-10 lg:hidden min-h-[450px] flex flex-col justify-center items-center">    
    <img src="<?php echo vbl_img( 'arvore.svg' ); ?>" alt="" class="hidden [@media(min-width:400px)]:block absolute left-[-15%] top-[-5%] w-[39%] [@media(min-width:768px)_and_(max-width:1023px)]:w-[52%] [@media(min-width:375px)_and_(max-width:765px)]:w-[88%] [@media(min-width:375px)_and_(max-width:765px)]:top-[-1%] h-auto pointer-events-none opacity-40">
		<div class="relative z-10 flex flex-col items-center text-center max-w-[700px] mx-auto gap-2">
		  <?php if ( '' !== $frase2_line1 ) : ?>
		  <p class="font-display text-[32px] leading-[40px] md:text-[44px] md:leading-[52px] text-[#0d5257] uppercase"><?php echo esc_html( $frase2_line1 ); ?></p>
		  <?php endif; ?>
		  <?php if ( '' !== $frase2_line2 ) : ?>
		  <p class="font-display text-[32px] leading-[40px] md:text-[44px] md:leading-[52px] text-[#0d5257] uppercase italic"><?php echo esc_html( $frase2_line2 ); ?></p>
		  <?php endif; ?>
		  <?php if ( '' !== $frase2_line3 ) : ?>
		  <p class="font-display text-[32px] leading-[40px] md:text-[44px] md:leading-[52px] text-[#0d5257] uppercase italic"><?php echo esc_html( $frase2_line3 ); ?></p>
		  <?php endif; ?>
		  <?php if ( '' !== $frase2_desc ) : ?>
		  <p class="font-body text-[12px] tracking-[1.2px] uppercase leading-[18px] mt-6 max-w-[450px] text-center"><?php echo esc_html( $frase2_desc ); ?></p>
		  <?php endif; ?>
		</div>
  </section>
  <!-- Desktop -->
  <section class="relative w-full bg-[#eee8e5] overflow-hidden hidden lg:block min-h-[420px] xl:min-h-[500px]" style="aspect-ratio: 1920/743;">
    <img src="<?php echo vbl_img( 'arvore.svg' ); ?>" alt="" class="absolute left-[-17.6%] top-[-4.3%] w-[35.2%] h-auto pointer-events-none">
    <div class="absolute inset-0 z-10 max-w-[1920px] mx-auto px-8 xl:px-14 flex flex-col items-center justify-center gap-[clamp(8px,0.9vw,18px)]">
      <?php if ( '' !== $frase2_line1 ) : ?>
      <p class="font-display text-[clamp(42px,4.8vw,100px)] leading-[1.02] text-[#0d5257] uppercase text-center whitespace-nowrap"><?php echo esc_html( $frase2_line1 ); ?></p>
      <?php endif; ?>
      <?php if ( '' !== $frase2_line2 || '' !== $frase2_desc ) : ?>
      <div class="grid grid-cols-[1fr_auto_1fr] items-center w-full gap-x-6 lg:gap-x-8 xl:gap-x-12">
        <div aria-hidden="true"></div>
        <?php if ( '' !== $frase2_line2 ) : ?>
        <p class="font-display text-[clamp(42px,4.8vw,100px)] leading-[1.02] text-[#0d5257] uppercase italic text-center whitespace-nowrap"><?php echo esc_html( $frase2_line2 ); ?></p>
        <?php else : ?>
        <div aria-hidden="true"></div>
        <?php endif; ?>
        <div class="flex justify-start">
          <?php if ( '' !== $frase2_desc ) : ?>
          <p class="font-body w-full max-w-[304px] text-[11px] xl:text-[12px] tracking-[1.2px] uppercase leading-[15px] text-left"><?php echo esc_html( $frase2_desc ); ?></p>
          <?php endif; ?>
        </div>
      </div>
      <?php endif; ?>
      <?php if ( '' !== $frase2_line3 ) : ?>
      <p class="font-display text-[clamp(42px,4.8vw,100px)] leading-[1.02] text-[#0d5257] uppercase italic text-center whitespace-nowrap"><?php echo esc_html( $frase2_line3 ); ?></p>
      <?php endif; ?>
    </div>
  </section>

  <!-- ====== NEWSLETTER ====== -->
  <?php get_template_part( 'template-parts/section', 'newsletter-home' ); ?>

<?php get_footer(); ?>

<?php
/**
 * Fallback menu for transparent header
 */
function vbl_fallback_menu_transparent() {
    $items = array(
        array( 'url' => '/hoteis', 'label' => 'Hotéis', 'dropdown' => true ),
        array( 'url' => '/o-grupo', 'label' => 'O Grupo' ),
        array( 'url' => '/experiencias', 'label' => 'Experiências' ),
        array( 'url' => '/gift-card', 'label' => 'Gift Card' ),
    );
    foreach ( $items as $item ) {
        $dropdown = ! empty( $item['dropdown'] ) ? ' <svg class="vbl-dropdown-arrow w-2 h-1" viewBox="0 0 8 4" fill="none"><path d="M1 0.5L4 3.5L7 0.5" stroke="white" stroke-width="1.2"/></svg>' : '';
        $extra = ! empty( $item['dropdown'] ) ? ' flex items-center gap-2' : '';
        $mega = ! empty( $item['dropdown'] ) ? ' data-mega-trigger data-mega-top="144"' : '';
        $label = function_exists( 'vbl__' ) ? vbl__( $item['label'] ) : $item['label'];
        $url   = function_exists( 'vbl_resolve_url' ) ? vbl_resolve_url( $item['url'] ) : home_url( $item['url'] );
        echo '<a href="' . esc_url( $url ) . '" class="vbl-nav-link-white text-[12px] xl:text-[14px] tracking-[1.1px] xl:tracking-[1.4px] uppercase text-white whitespace-nowrap' . $extra . '"' . $mega . '>' . esc_html( $label ) . $dropdown . '</a>';
    }
}