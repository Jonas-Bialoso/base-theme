<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/* Fallback do menu quando nenhum menu foi atribuído ao local "primary". */
if ( ! function_exists( 'bsx_nav_fallback' ) ) {
	function bsx_nav_fallback( $args ) {
		$cls = isset( $args['menu_class'] ) ? $args['menu_class'] : 'menu';
		echo '<ul class="' . esc_attr( $cls ) . '">';
		echo '<li><a href="' . esc_url( home_url( '/' ) ) . '">Início</a></li>';
		foreach ( array( 'sobre' => 'Sobre', 'blog' => 'Blog', 'contato' => 'Contato' ) as $slug => $label ) {
			$p = get_page_by_path( $slug );
			$url = $p ? get_permalink( $p ) : home_url( '/' . $slug . '/' );
			echo '<li><a href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a></li>';
		}
		echo '</ul>';
	}
}
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>

<header class="site-header" id="site-header">
  <div class="site-header__inner">
    <a class="site-header__brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
      <?php if ( has_custom_logo() ) { the_custom_logo(); } else { echo esc_html( get_bloginfo( 'name' ) ); } ?>
    </a>
    <nav class="site-nav" aria-label="Principal">
      <?php wp_nav_menu( array( 'theme_location' => 'primary', 'container' => false, 'menu_class' => 'site-nav__list', 'fallback_cb' => 'bsx_nav_fallback', 'depth' => 2 ) ); ?>
      <a <?php bsx_link_attrs( 'contact_url' ); ?> class="btn btn--contact"><span><?php echo esc_html( bsx_opt( 'btn_primary_label', 'Contato' ) ); ?></span><span class="btn__icon"><?php echo bsx_arrow_svg(); ?></span></a>
    </nav>
    <button class="site-burger" id="site-burger" aria-label="Abrir menu" aria-expanded="false" type="button">
      <span class="site-burger__lines" aria-hidden="true"><span></span><span></span><span></span></span>
    </button>
  </div>
</header>

<div class="mobile-drawer" id="mobile-drawer" aria-hidden="true">
  <div class="mobile-drawer__panel">
    <?php wp_nav_menu( array( 'theme_location' => 'primary', 'container' => false, 'menu_class' => 'mobile-drawer__list', 'fallback_cb' => 'bsx_nav_fallback', 'depth' => 2 ) ); ?>
    <a <?php bsx_link_attrs( 'contact_url' ); ?> class="btn btn--primary mobile-drawer__cta" data-close><span><?php echo esc_html( bsx_opt( 'btn_primary_label', 'Contato' ) ); ?></span></a>
  </div>
  <button class="mobile-drawer__backdrop" id="mobile-drawer-backdrop" aria-label="Fechar menu" type="button"></button>
</div>
