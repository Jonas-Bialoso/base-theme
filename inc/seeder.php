<?php
/**
 * Seeder one-shot — popula o site com a estrutura padrão na ativação do tema.
 * Idempotente (marca cada item com meta _bsx_seed). Versionado: bump BSX_SEED_VER
 * p/ re-rodar partes novas. Roda em after_switch_theme + admin_init (se desatualizado).
 */
if ( ! defined( 'ABSPATH' ) ) exit;

define( 'BSX_SEED_VER', 1 );

function bsx_seed_run() {
	if ( (int) get_option( 'bsx_seed_ver', 0 ) >= BSX_SEED_VER ) return;

	/* Categorias do blog */
	$cats = array( 'novidades' => 'Novidades', 'guias' => 'Guias', 'cases' => 'Cases' );
	foreach ( $cats as $slug => $name ) {
		if ( ! get_term_by( 'slug', $slug, 'category' ) ) wp_insert_term( $name, 'category', array( 'slug' => $slug ) );
	}

	/* Posts de exemplo */
	for ( $i = 1; $i <= 6; $i++ ) {
		$key = 'post-' . $i;
		if ( bsx_seed_exists( 'post', $key ) ) continue;
		$cat_slug = array_keys( $cats )[ ( $i - 1 ) % 3 ];
		$term = get_term_by( 'slug', $cat_slug, 'category' );
		$id = wp_insert_post( array(
			'post_type' => 'post', 'post_status' => 'publish',
			'post_title' => 'Post de exemplo ' . $i,
			'post_content' => "<h2>Subtítulo de exemplo</h2>\n<p>Conteúdo de exemplo do post $i. Substitua pelo conteúdo real.</p>\n<h3>Mais um trecho</h3>\n<p>Outro parágrafo de exemplo para testar o sumário e a tipografia.</p>",
			'post_excerpt' => 'Resumo de exemplo do post ' . $i . '.',
		) );
		if ( $id && $term ) wp_set_post_categories( $id, array( $term->term_id ) );
		if ( $id ) update_post_meta( $id, '_bsx_seed', $key );
	}

	/* Páginas + templates */
	$pages = array(
		array( 'slug' => 'inicio', 'title' => 'Início', 'tpl' => 'front-page.php', 'front' => true ),
		array( 'slug' => 'sobre',  'title' => 'Sobre',  'tpl' => '' ),
		array( 'slug' => 'blog',   'title' => 'Blog',   'tpl' => 'page-blog.php' ),
		array( 'slug' => 'politica-de-privacidade', 'title' => 'Política de Privacidade', 'tpl' => 'page-legal.php' ),
		array( 'slug' => 'contato', 'title' => 'Contato', 'tpl' => '' ),
	);
	$page_ids = array();
	foreach ( $pages as $p ) {
		$existing = get_page_by_path( $p['slug'] );
		if ( $existing ) { $page_ids[ $p['slug'] ] = $existing->ID; continue; }
		$id = wp_insert_post( array(
			'post_type' => 'page', 'post_status' => 'publish',
			'post_title' => $p['title'], 'post_name' => $p['slug'],
			'post_content' => '<p>Conteúdo da página ' . $p['title'] . '.</p>',
		) );
		if ( $id && $p['tpl'] ) update_post_meta( $id, '_wp_page_template', $p['tpl'] );
		if ( $id ) { update_post_meta( $id, '_bsx_seed', 'page-' . $p['slug'] ); $page_ids[ $p['slug'] ] = $id; }
		if ( ! empty( $p['front'] ) && $id ) {
			update_option( 'show_on_front', 'page' );
			update_option( 'page_on_front', $id );
		}
	}
	if ( ! empty( $page_ids['blog'] ) ) update_option( 'page_for_posts', $page_ids['blog'] );

	/* Depoimentos de exemplo */
	for ( $i = 1; $i <= 3; $i++ ) {
		$key = 'testi-' . $i;
		if ( bsx_seed_exists( 'bsx_testimonial', $key ) ) continue;
		$id = wp_insert_post( array( 'post_type' => 'bsx_testimonial', 'post_status' => 'publish', 'post_title' => 'Depoimento ' . $i ) );
		if ( $id ) update_post_meta( $id, '_bsx_seed', $key );
	}

	/* Logos de exemplo (sem imagem — adicione a imagem destacada no admin) */
	for ( $i = 1; $i <= 4; $i++ ) {
		$key = 'logo-' . $i;
		if ( bsx_seed_exists( 'bsx_logo', $key ) ) continue;
		$id = wp_insert_post( array( 'post_type' => 'bsx_logo', 'post_status' => 'publish', 'post_title' => 'Cliente ' . $i ) );
		if ( $id ) update_post_meta( $id, '_bsx_seed', $key );
	}

	/* Menu principal */
	$menu_name = 'Menu principal';
	$menu = wp_get_nav_menu_object( $menu_name );
	if ( ! $menu ) {
		$menu_id = wp_create_nav_menu( $menu_name );
		foreach ( array( 'inicio' => 'Início', 'sobre' => 'Sobre', 'blog' => 'Blog', 'contato' => 'Contato' ) as $slug => $label ) {
			if ( empty( $page_ids[ $slug ] ) ) continue;
			wp_update_nav_menu_item( $menu_id, 0, array(
				'menu-item-title' => $label, 'menu-item-object' => 'page',
				'menu-item-object-id' => $page_ids[ $slug ], 'menu-item-type' => 'post_type', 'menu-item-status' => 'publish',
			) );
		}
		$locations = get_theme_mod( 'nav_menu_locations', array() );
		$locations['primary'] = $menu_id;
		set_theme_mod( 'nav_menu_locations', $locations );
	}

	update_option( 'bsx_seed_ver', BSX_SEED_VER );
}

function bsx_seed_exists( $type, $key ) {
	$q = get_posts( array( 'post_type' => $type, 'post_status' => 'any', 'numberposts' => 1, 'fields' => 'ids', 'meta_key' => '_bsx_seed', 'meta_value' => $key ) );
	return ! empty( $q );
}

add_action( 'after_switch_theme', 'bsx_seed_run' );
add_action( 'admin_init', function () {
	if ( (int) get_option( 'bsx_seed_ver', 0 ) < BSX_SEED_VER ) bsx_seed_run();
} );
