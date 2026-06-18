<?php
/**
 * Blog — listagem AJAX: paginação + filtro de categoria/ordenar/busca atualizam
 * o grid sem recarregar a página. Mesma renderização no carregamento e no AJAX.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

define( 'BSX_BLOG_PER_PAGE', 6 );

/* query da listagem com os filtros */
function bsx_blog_wp_query( $page = 1, $cat = '', $sort = 'recent', $q = '' ) {
	$args = array(
		'post_type'           => 'post',
		'posts_per_page'      => BSX_BLOG_PER_PAGE,
		'paged'               => max( 1, intval( $page ) ),
		'ignore_sticky_posts' => true,
	);
	if ( $cat !== '' )  $args['category_name'] = sanitize_title( $cat );
	if ( $q !== '' )    $args['s']             = sanitize_text_field( $q );
	switch ( $sort ) {
		case 'old': $args['orderby'] = 'date';  $args['order'] = 'ASC';  break;
		case 'az':  $args['orderby'] = 'title'; $args['order'] = 'ASC';  break;
		default:    $args['orderby'] = 'date';  $args['order'] = 'DESC'; break;
	}
	return new WP_Query( $args );
}

/* HTML dos cards (igual ao estático) */
function bsx_blog_grid_html( $query ) {
	ob_start();
	if ( $query->have_posts() ) {
		$i = 0;
		while ( $query->have_posts() ) { $query->the_post(); bsx_post_card( $i ); $i++; }
	} else {
		echo '<p class="blog-empty">Nenhum conteúdo encontrado para esse filtro.</p>';
	}
	wp_reset_postdata();
	return ob_get_clean();
}

/* HTML da paginação (só se houver mais de 1 página) */
function bsx_blog_pager_html( $query, $current = 1 ) {
	$total = (int) $query->max_num_pages;
	if ( $total < 2 ) return '';
	ob_start();
	echo '<nav class="blog-pager" aria-label="Paginação">';
	for ( $p = 1; $p <= $total; $p++ ) {
		$is = ( $p === (int) $current );
		printf(
			'<a href="#" class="blog-pager__num%s" data-page="%d"%s>%d</a>',
			$is ? ' is-active' : '',
			$p,
			$is ? ' aria-current="page"' : '',
			$p
		);
	}
	echo '</nav>';
	return ob_get_clean();
}

/* endpoint AJAX */
add_action( 'wp_ajax_bsx_blog_filter', 'bsx_blog_ajax' );
add_action( 'wp_ajax_nopriv_bsx_blog_filter', 'bsx_blog_ajax' );
function bsx_blog_ajax() {
	check_ajax_referer( 'bsx_blog', 'nonce' );
	$page = isset( $_POST['page'] ) ? intval( $_POST['page'] ) : 1;
	$cat  = isset( $_POST['cat'] )  ? sanitize_text_field( wp_unslash( $_POST['cat'] ) )  : '';
	$sort = isset( $_POST['sort'] ) ? sanitize_text_field( wp_unslash( $_POST['sort'] ) ) : 'recent';
	$q    = isset( $_POST['q'] )    ? sanitize_text_field( wp_unslash( $_POST['q'] ) )    : '';

	$query = bsx_blog_wp_query( $page, $cat, $sort, $q );
	wp_send_json_success( array(
		'grid'  => bsx_blog_grid_html( $query ),
		'pager' => bsx_blog_pager_html( $query, $page ),
	) );
}
