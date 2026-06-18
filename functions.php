<?php
/**
 * Base Theme — functions.php
 * Prefixo placeholder: bsx / BSX  (renomeie com setup.js ao iniciar um projeto).
 */

if ( ! defined( 'ABSPATH' ) ) exit;

define( 'BSX_VER', '1.0.0' );
define( 'BSX_URI', trailingslashit( get_template_directory_uri() ) );
define( 'BSX_DIR', trailingslashit( get_template_directory() ) );

/* ---------------------------------------------------------------------------
 * Cache-bust por NOME DE ARQUIVO (não por ?ver=).
 * Otimizadores/CDN às vezes removem a query string e cacheiam estáticos por
 * muito tempo, congelando o navegador numa versão antiga. Copiamos o asset p/
 * um nome versionado (main.<mtime>.css) NA MESMA PASTA (preserva url(../images))
 * — cada deploy muda o mtime => URL nova => cache quebra sozinho.
 * ------------------------------------------------------------------------- */
function bsx_busted_url( $rel ) {
	$src = BSX_DIR . $rel;
	if ( ! file_exists( $src ) ) return BSX_URI . $rel;
	$mt   = filemtime( $src );
	$info = pathinfo( $rel );
	$dir  = $info['dirname'];
	$vrel = ( $dir === '.' ? '' : $dir . '/' ) . $info['filename'] . '.' . $mt . '.' . $info['extension'];
	$vabs = BSX_DIR . $vrel;
	if ( ! file_exists( $vabs ) ) {
		$pattern = BSX_DIR . ( $dir === '.' ? '' : $dir . '/' ) . $info['filename'] . '.*.' . $info['extension'];
		foreach ( (array) glob( $pattern ) as $old ) { if ( $old !== $vabs ) @unlink( $old ); }
		if ( ! @copy( $src, $vabs ) ) return BSX_URI . $rel;
	}
	return BSX_URI . $vrel;
}

/* ---------------------------------------------------------------------------
 * Setup
 * ------------------------------------------------------------------------- */
add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'automatic-feed-links' );
	register_nav_menus( array(
		'primary' => 'Menu principal',
		'footer'  => 'Menu do rodapé',
	) );
} );

/* ---------------------------------------------------------------------------
 * Assets
 * ------------------------------------------------------------------------- */
add_action( 'wp_enqueue_scripts', function () {
	// CSS principal — cache-bust pelo NOME do arquivo (sobrevive à remoção de ?ver=)
	wp_enqueue_style( 'bsx-main', bsx_busted_url( 'assets/css/main.css' ), array(), null );

	// JS global (menu mobile + reveal + carrosséis + vídeo) — no HEAD p/ a classe
	// .bsx-anim entrar antes do paint e não causar flash.
	wp_enqueue_script( 'bsx-theme', bsx_busted_url( 'assets/js/theme.js' ), array(), null, false );
} );

/* Otimizadores não devem mexer no theme.js (precisa rodar cedo e isolado). */
add_filter( 'script_loader_tag', function ( $tag, $handle ) {
	if ( 'bsx-theme' === $handle ) {
		$tag = str_replace( array( ' defer', ' async' ), '', $tag );
		$tag = str_replace( '<script ', '<script data-no-optimize="1" data-cfasync="false" ', $tag );
	}
	return $tag;
}, 999, 2 );

/* HTML do front-end não-cacheável (evita alterações "sumirem" por dias). */
add_action( 'send_headers', function () {
	if ( is_admin() ) return;
	header_remove( 'Expires' );
	header( 'Cache-Control: no-cache, must-revalidate, max-age=0' );
	header( 'Pragma: no-cache' );
}, 99 );

/* Permite upload de SVG (admin). */
add_filter( 'upload_mimes', function ( $m ) { $m['svg'] = 'image/svg+xml'; return $m; } );
add_filter( 'wp_check_filetype_and_ext', function ( $data, $file, $filename, $mimes ) {
	if ( substr( $filename, -4 ) === '.svg' ) { $data['ext'] = 'svg'; $data['type'] = 'image/svg+xml'; }
	return $data;
}, 10, 4 );

/* Busca só em posts (blog). */
add_action( 'pre_get_posts', function ( $q ) {
	if ( ! is_admin() && $q->is_main_query() && $q->is_search() ) {
		$q->set( 'post_type', 'post' );
	}
} );

/* ---------------------------------------------------------------------------
 * Módulos
 * ------------------------------------------------------------------------- */
require BSX_DIR . 'inc/options.php';
require BSX_DIR . 'inc/helpers.php';
require BSX_DIR . 'inc/cpt-testimonial.php';
require BSX_DIR . 'inc/cpt-logo.php';
require BSX_DIR . 'inc/blog-ajax.php';
require BSX_DIR . 'inc/seeder.php';
