<?php
/**
 * 404 Template
 *
 * @package Vila_Baleira
 */

get_header();

$home_url = function_exists( 'pll_home_url' ) ? pll_home_url() : home_url( '/' );
$msg_404  = function_exists( 'vbl__' )
    ? vbl__( 'A página que procura não foi encontrada. Talvez tenha sido movida ou já não exista.' )
    : 'A página que procura não foi encontrada. Talvez tenha sido movida ou já não exista.';
$btn_404  = function_exists( 'vbl__' ) ? vbl__( 'Voltar ao início' ) : 'Voltar ao início';
?>

<main class="max-w-[1920px] mx-auto px-6 md:px-10 xl:px-[160px] py-28 xl:py-[200px] min-h-[60vh] flex flex-col items-center justify-center text-center">
  <h1 class="font-display text-[64px] leading-[68px] lg:text-[100px] lg:leading-[100px] text-[#0d5257] uppercase mb-8">404</h1>
  <p class="font-body font-light text-[16px] leading-[24px] text-black/80 mb-12 max-w-[480px]"><?php echo esc_html( $msg_404 ); ?></p>
  <a href="<?php echo esc_url( $home_url ); ?>" class="group vbl-btn font-body inline-flex items-center gap-12 sm:gap-16 px-4 py-2 border-t border-b border-[#bc945b] text-[#bc945b] text-[14px] tracking-[1.4px] uppercase">
    <span><?php echo esc_html( $btn_404 ); ?></span>
    <svg class="w-[10px] h-[10px] transition-transform duration-300 group-hover:rotate-45 fill-none" viewBox="0 0 11 11" fill="none" aria-hidden="true">
      <path d="M10.8535 10.5H9.85352V1.70703L0.707031 10.8535L0 10.1465L9.14648 1H0.353516V0H10.3535C10.6297 0 10.8535 0.223858 10.8535 0.5V10.5Z" fill="currentColor"/>
    </svg>
  </a>
</main>

<?php get_footer(); ?>
