<?php
/* Template Name: Vila Baleira — Notícias */
get_header();
?>

<!-- Spacer for fixed header (this page has no immersive hero) -->
<div class="h-20"></div>

<?php
// ── HERO TÍTULO ──
$hero_subtitle     = vbl_field( 'vbl_noticias_hero_subtitle', false, 'sit amet consectetur Lorem ipsum dolor' );
$hero_title        = vbl_field( 'vbl_noticias_hero_title', false, 'Notícias' );
$hero_desc         = vbl_field( 'vbl_noticias_hero_desc', false, 'Convallis odio massa pellentesque elit non eu fusce auctor mattis. Diam integer ultricies vitae. Lorem ipsum dolor sit amet consectetur.' );
$hero_desc_desktop = vbl_field( 'vbl_noticias_hero_desc_desktop', false, 'Convallis odio massa pellentesque elit non eu fusce auctor mattis. Diam integer ultricies vitae. Lorem ipsum dolor sit amet consectetur. Convallis odio massa pellentesque elit non eu fusce auctor mattis.' );
$flor_img          = vbl_field( 'vbl_noticias_hero_flor', false, vbl_img( 'noticias/flor.svg' ) );
if ( empty( $flor_img ) ) $flor_img = vbl_img( 'noticias/flor.svg' );
$posts_per_page    = (int) vbl_field( 'vbl_noticias_posts_per_page', false, 6 );
if ( $posts_per_page < 1 ) $posts_per_page = 6;
?>

<!-- ====== HERO TÍTULO — Mobile/Tablet ====== -->
<section class="lg:hidden px-6 md:px-10">
  <div class="relative py-10 md:py-14 flex flex-col items-center text-center">
    <div class="flex items-center gap-3 mb-3">
      <div class="w-8 h-px bg-[#BC945B]"></div>
      <span class="font-body text-[11px] tracking-[1.1px] uppercase text-[#0d5257]"><?php echo esc_html( function_exists( 'vbl__' ) ? vbl__( $hero_subtitle ) : $hero_subtitle ); ?></span>
      <div class="w-8 h-px bg-[#BC945B]"></div>
    </div>
    <h1 class="font-display text-[clamp(48px,12.8vw,72px)] leading-[clamp(52px,13.3vw,76px)] text-[#0d5257] uppercase mb-5"><?php echo wp_kses_post( function_exists( 'vbl__' ) ? vbl__( $hero_title ) : $hero_title ); ?></h1>
    <p class="font-body font-light text-[13px] leading-[19px] text-black/80 max-w-[400px]"><?php echo esc_html( function_exists( 'vbl__' ) ? vbl__( $hero_desc ) : $hero_desc ); ?></p>
  </div>
</section>

<!-- ====== HERO TÍTULO — Desktop ====== -->
<section class="hidden lg:block max-w-[1920px] mx-auto">
  <div class="relative" style="padding:clamp(56px,5.21vw,100px) 16.67% clamp(24px,2.08vw,40px)">
    <div class="flex items-center gap-4">
      <div class="w-10 h-px bg-[#BC945B]"></div>
      <span class="font-body text-[14px] tracking-[1.4px] uppercase text-[#0d5257]"><?php echo esc_html( function_exists( 'vbl__' ) ? vbl__( $hero_subtitle ) : $hero_subtitle ); ?></span>
    </div>
    <h1 class="font-display text-[clamp(56px,5.21vw,100px)] leading-[clamp(56px,5.21vw,100px)] text-[#0d5257] uppercase mt-[24px]"><?php echo wp_kses_post( function_exists( 'vbl__' ) ? vbl__( $hero_title ) : $hero_title ); ?></h1>
    <p class="font-body font-light text-[clamp(13px,0.83vw,16px)] leading-[clamp(19px,1.25vw,24px)] mt-[clamp(16px,1.56vw,30px)] ml-[clamp(40px,4.17vw,80px)] max-w-[clamp(400px,33.33vw,640px)]"><?php echo esc_html( function_exists( 'vbl__' ) ? vbl__( $hero_desc_desktop ) : $hero_desc_desktop ); ?></p>
    <img src="<?php echo esc_url( $flor_img ); ?>" alt="" id="heroFlor" class="absolute pointer-events-none transition-transform duration-500 ease-out" style="right:clamp(40px,5.21vw,100px);bottom:clamp(-20px,-1.04vw,-40px);width:clamp(140px,11.04vw,212px);z-index:-1">
  </div>
</section>

<?php
// ── GRID DE NOTÍCIAS ──
$fallback_img = vbl_img( 'noticias/noticia-1.jpg' );

// Fallback mock data (usado quando CPT tem menos de 6 posts)
$fallback_template = array(
  'title' => 'Exemplo de título para notícia ou um evento a acontecer em 2026',
  'desc'  => 'Lorem ipsum dolor sit amet consectetur. Penatibus posuere eget etiam viverra interdum ultricies enim. Egestas posuere lectus tempor in sed neque.',
);
$fallback_imgs = array(
  vbl_img( 'noticias/noticia-1.jpg' ),
  vbl_img( 'noticias/noticia-2.jpg' ),
  vbl_img( 'noticias/noticia-3.jpg' ),
  vbl_img( 'noticias/noticia-4.jpg' ),
  vbl_img( 'noticias/noticia-5.jpg' ),
  vbl_img( 'noticias/noticia-6.jpg' ),
);

// WP_Query for CPT vbl_noticia
$paged = get_query_var( 'paged' ) ? get_query_var( 'paged' ) : 1;
$query_args = array(
  'post_type'      => 'vbl_noticia',
  'posts_per_page' => $posts_per_page,
  'paged'          => $paged,
  'orderby'        => 'date',
  'order'          => 'DESC',
);
if ( function_exists( 'pll_current_language' ) ) {
    $cur_lang = pll_current_language( 'slug' );
    if ( ! empty( $cur_lang ) ) {
        $query_args['lang'] = $cur_lang;
    }
}
$noticias_query = new WP_Query( $query_args );

// Build unified items: reais primeiro (com permalink), depois fallback (design mock)
// Fallback link aponta para modelo-noticia (página de demonstração) para nunca ter "#"
$modelo_url = home_url( '/modelo-noticia' );
$noticias_items = array();
if ( $noticias_query->have_posts() ) {
  while ( $noticias_query->have_posts() ) {
    $noticias_query->the_post();
    $img_real = get_the_post_thumbnail_url( get_the_ID(), 'large' );
    $noticias_items[] = array(
      'img'      => $img_real ?: $fallback_img,
      'title'    => get_the_title(),
      'desc'     => get_the_excerpt() ?: $fallback_template['desc'],
      'link'     => get_permalink(),
      'fallback' => false,
    );
  }
  wp_reset_postdata();
}
// Completar até 6 com fallback mock
$fb_i = 0;
while ( count( $noticias_items ) < 6 ) {
  $noticias_items[] = array(
    'img'      => $fallback_imgs[ $fb_i % 6 ],
    'title'    => $fallback_template['title'],
    'desc'     => $fallback_template['desc'],
    'link'     => $modelo_url,
    'fallback' => true,
  );
  $fb_i++;
}

$total_pages = $noticias_query->have_posts() ? $noticias_query->max_num_pages : 1;
if ( $total_pages < 1 ) $total_pages = 1;
?>

<!-- ====== GRID DE NOTÍCIAS ====== -->
<section class="max-w-[1920px] mx-auto px-6 md:px-10 xl:px-0 pb-[clamp(48px,4.17vw,80px)]">
  <div class="lg:mx-auto" style="max-width:1280px">
    <div class="grid grid-cols-1 md:grid-cols-2" style="gap:clamp(32px,3.33vw,64px)">
      <?php foreach ( $noticias_items as $noticia ) : ?>
        <a href="<?php echo esc_url( $noticia['link'] ); ?>" class="group flex flex-col" style="gap:clamp(20px,2.08vw,40px)">
          <div class="overflow-hidden">
            <img src="<?php echo esc_url( $noticia['img'] ); ?>" alt="<?php echo esc_attr( $noticia['title'] ); ?>" class="w-full aspect-[720/400] object-cover group-hover:scale-105 transition-transform duration-500 ease-out">
          </div>
          <div class="flex" style="gap:clamp(12px,1.25vw,24px)">
            <p class="font-display font-medium text-[clamp(13px,0.83vw,16px)] leading-[clamp(19px,1.25vw,24px)] text-[#0d5257] uppercase w-1/2"><?php echo esc_html( $noticia['title'] ); ?></p>
            <p class="font-body font-light text-[clamp(12px,0.73vw,14px)] leading-[clamp(18px,1.04vw,20px)] text-black/60 w-1/2"><?php echo esc_html( $noticia['desc'] ); ?></p>
          </div>
        </a>
      <?php endforeach; ?>
    </div>

    <!-- Paginação -->
    <nav aria-label="<?php echo esc_attr( function_exists( 'vbl__' ) ? vbl__( 'Paginação' ) : 'Paginação' ); ?>" class="flex items-center gap-6 md:gap-8 mt-[clamp(40px,4.17vw,80px)]">
      <div class="flex-1 h-px bg-[#bc945b]"></div>

      <div class="font-body flex items-center gap-5 flex-shrink-0">
        <?php if ( $paged > 1 ) : ?>
          <a href="<?php echo esc_url( get_pagenum_link( $paged - 1 ) ); ?>" aria-label="<?php echo esc_attr( function_exists( 'vbl__' ) ? vbl__( 'Página anterior' ) : 'Página anterior' ); ?>" class="group inline-flex items-center justify-center p-1 text-[#0d5257] hover:text-[#bc945b] transition-colors duration-300 cursor-pointer">
            <svg class="w-[6px] h-[10px] transition-transform duration-300 group-hover:-translate-x-0.5" viewBox="0 0 6 10" fill="none" aria-hidden="true"><path d="M5 1L1 5L5 9" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
          </a>
        <?php else : ?>
          <span aria-disabled="true" class="inline-flex items-center justify-center p-1 text-[#0d5257]/25 cursor-default">
            <svg class="w-[6px] h-[10px]" viewBox="0 0 6 10" fill="none" aria-hidden="true"><path d="M5 1L1 5L5 9" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
          </span>
        <?php endif; ?>

        <?php for ( $i = 1; $i <= $total_pages; $i++ ) : ?>
          <?php if ( $i === (int) $paged ) : ?>
            <span aria-current="page" class="font-body text-[14px] leading-none tracking-[1.4px] text-[#bc945b] font-medium underline underline-offset-[5px] decoration-[#bc945b] decoration-1"><?php echo $i; ?></span>
          <?php else : ?>
            <a href="<?php echo esc_url( get_pagenum_link( $i ) ); ?>" class="font-body text-[14px] leading-none tracking-[1.4px] text-[#0d5257] font-normal hover:text-[#bc945b] hover:underline underline-offset-[5px] decoration-[#bc945b] decoration-1 transition-colors duration-300 cursor-pointer"><?php echo $i; ?></a>
          <?php endif; ?>
        <?php endfor; ?>

        <?php if ( $paged < $total_pages ) : ?>
          <a href="<?php echo esc_url( get_pagenum_link( $paged + 1 ) ); ?>" aria-label="<?php echo esc_attr( function_exists( 'vbl__' ) ? vbl__( 'Próxima página' ) : 'Próxima página' ); ?>" class="group inline-flex items-center justify-center p-1 text-[#0d5257] hover:text-[#bc945b] transition-colors duration-300 cursor-pointer">
            <svg class="w-[6px] h-[10px] transition-transform duration-300 group-hover:translate-x-0.5" viewBox="0 0 6 10" fill="none" aria-hidden="true"><path d="M1 1L5 5L1 9" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
          </a>
        <?php else : ?>
          <span aria-disabled="true" class="inline-flex items-center justify-center p-1 text-[#0d5257]/25 cursor-default">
            <svg class="w-[6px] h-[10px]" viewBox="0 0 6 10" fill="none" aria-hidden="true"><path d="M1 1L5 5L1 9" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
          </span>
        <?php endif; ?>
      </div>
    </nav>
  </div>
</section>

<?php
// ── NEWSLETTER ──
$nl_subtitle = vbl_field( 'vbl_noticias_nl_subtitle', false, 'Subscreva a nossa' );
$nl_title    = vbl_field( 'vbl_noticias_nl_title', false, 'Newsletter' );
$nl_desc     = vbl_field( 'vbl_noticias_nl_desc', false, 'Seja o primeiro a receber as novidades sobre os nossos hotéis.' );
$arvore_img  = vbl_img( 'arvore.svg' );
$seta_dourada = vbl_img( 'seta-dourada.svg' );
?>

<!-- ====== NEWSLETTER ====== -->
<?php get_template_part( 'template-parts/section', 'newsletter' ); ?>

<?php get_footer(); ?>
