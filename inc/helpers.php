<?php
/**
 * Helpers genéricos do tema base (markup neutro — estilize em main.css).
 */
if ( ! defined( 'ABSPATH' ) ) exit;

/* URL de um asset do tema. */
function bsx_asset( $rel ) { return BSX_URI . ltrim( $rel, '/' ); }

/* Seta SVG reutilizável. */
function bsx_arrow_svg() {
	return '<svg width="14" height="12" viewBox="0 0 14 12" fill="none" aria-hidden="true"><path d="M.75 6h12.5m0 0L8.25 1m5 5l-5 5" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/></svg>';
}

/* Thumb do post (featured ou placeholder). */
function bsx_post_thumb( $size = 'large' ) {
	if ( has_post_thumbnail() ) return get_the_post_thumbnail_url( get_the_ID(), $size );
	return bsx_asset( 'assets/images/placeholder.svg' );
}

/* Primeira categoria do post (nome + slug). */
function bsx_post_cat() {
	$cats = get_the_category();
	if ( ! $cats ) return array( 'name' => 'Blog', 'slug' => '' );
	return array( 'name' => $cats[0]->name, 'slug' => $cats[0]->slug );
}

/* Card de post (usado no grid do blog e no AJAX). */
function bsx_post_card() {
	$perma = get_permalink();
	$thumb = bsx_post_thumb( 'large' );
	$cat   = bsx_post_cat();
	ob_start(); ?>
	<article class="post-card" data-cat="<?php echo esc_attr( $cat['slug'] ); ?>" data-date="<?php echo esc_attr( get_the_date( 'Y-m-d' ) ); ?>">
		<a class="post-card__media" href="<?php echo esc_url( $perma ); ?>"><img src="<?php echo esc_url( $thumb ); ?>" alt="" loading="lazy"></a>
		<div class="post-card__body">
			<span class="post-card__tag"><?php echo esc_html( $cat['name'] ); ?></span>
			<h3 class="post-card__title"><a href="<?php echo esc_url( $perma ); ?>"><?php echo esc_html( get_the_title() ); ?></a></h3>
			<a class="post-card__more" href="<?php echo esc_url( $perma ); ?>" aria-label="Ler mais"><?php echo bsx_arrow_svg(); ?></a>
		</div>
	</article>
	<?php return ob_get_clean();
}

/* Grid simples de posts. */
function bsx_blog_grid( $per_page = 6 ) {
	$q = new WP_Query( array( 'post_type' => 'post', 'posts_per_page' => $per_page, 'ignore_sticky_posts' => 1 ) );
	echo '<div class="post-grid">';
	while ( $q->have_posts() ) : $q->the_post(); echo bsx_post_card(); endwhile;
	echo '</div>';
	wp_reset_postdata();
}

/* Cards de uma categoria específica. */
function bsx_blog_cat_cards( $cat_slug, $n = 3 ) {
	$q = new WP_Query( array( 'post_type' => 'post', 'category_name' => $cat_slug, 'posts_per_page' => $n, 'ignore_sticky_posts' => 1 ) );
	while ( $q->have_posts() ) : $q->the_post(); echo bsx_post_card(); endwhile;
	wp_reset_postdata();
}

/* Conteúdos relacionados (mesma categoria, exclui o atual). */
function bsx_render_related_cards( $exclude_id = 0, $n = 3 ) {
	$cats = wp_get_post_categories( $exclude_id );
	$q = new WP_Query( array(
		'post_type' => 'post', 'posts_per_page' => $n, 'post__not_in' => array( $exclude_id ),
		'category__in' => $cats ? $cats : array(), 'ignore_sticky_posts' => 1,
	) );
	if ( ! $q->have_posts() ) {
		$q = new WP_Query( array( 'post_type' => 'post', 'posts_per_page' => $n, 'post__not_in' => array( $exclude_id ) ) );
	}
	while ( $q->have_posts() ) : $q->the_post(); echo bsx_post_card(); endwhile;
	wp_reset_postdata();
}

/* Grid de arquivo (categoria/autor/busca). */
function bsx_archive_grid() {
	echo '<div class="post-grid">';
	while ( have_posts() ) : the_post(); echo bsx_post_card(); endwhile;
	echo '</div>';
}

/* Categorias do blog no rodapé (exclui a default vazia). */
function bsx_footer_categories() {
	$cats = get_categories( array( 'hide_empty' => true, 'exclude' => array( (int) get_option( 'default_category' ) ) ) );
	foreach ( $cats as $c ) {
		echo '<a href="' . esc_url( get_category_link( $c->term_id ) ) . '">' . esc_html( $c->name ) . '</a>';
	}
}

/* ---- Depoimentos (CPT bsx_testimonial) — carrossel + vídeo ---- */
function bsx_render_testimonials() {
	$q = new WP_Query( array( 'post_type' => 'bsx_testimonial', 'posts_per_page' => -1, 'orderby' => 'menu_order date', 'order' => 'ASC' ) );
	if ( ! $q->have_posts() ) { wp_reset_postdata(); return; }
	echo '<div class="testimonials"><div class="testimonials__track" id="bsxTestimTrack">';
	while ( $q->have_posts() ) : $q->the_post();
		$video  = get_post_meta( get_the_ID(), '_bsx_video_url', true );
		$poster = has_post_thumbnail() ? get_the_post_thumbnail_url( get_the_ID(), 'full' ) : bsx_asset( 'assets/images/placeholder.svg' );
		?>
		<article class="testimonials__card" data-video="<?php echo esc_url( $video ); ?>">
			<img class="testimonials__poster" src="<?php echo esc_url( $poster ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>" loading="lazy">
			<?php if ( $video ) : ?><button class="testimonials__play" type="button" aria-label="Reproduzir">&#9654;</button><?php endif; ?>
		</article>
		<?php
	endwhile;
	echo '</div><div class="testimonials__nav"><button class="testimonials__arrow testimonials__arrow--prev" type="button" aria-label="Anterior">&lsaquo;</button><div class="testimonials__dots" id="bsxTestimDots"></div><button class="testimonials__arrow testimonials__arrow--next" type="button" aria-label="Próximo">&rsaquo;</button></div></div>';
	wp_reset_postdata();
}

/* ---- Logos (CPT bsx_logo) — faixa ---- */
function bsx_render_logos() {
	$q = new WP_Query( array( 'post_type' => 'bsx_logo', 'posts_per_page' => -1, 'orderby' => 'menu_order date', 'order' => 'ASC' ) );
	while ( $q->have_posts() ) : $q->the_post();
		if ( ! has_post_thumbnail() ) continue;
		$img = get_the_post_thumbnail_url( get_the_ID(), 'full' );
		$url = get_post_meta( get_the_ID(), '_bsx_logo_url', true );
		$tag = $url ? 'a' : 'span';
		$attr = $url ? ' href="' . esc_url( $url ) . '" target="_blank" rel="noopener"' : '';
		echo '<' . $tag . ' class="logo-item"' . $attr . '><img src="' . esc_url( $img ) . '" alt="' . esc_attr( get_the_title() ) . '"></' . $tag . '>';
	endwhile;
	wp_reset_postdata();
}

/* ---- Sumário (TOC) a partir dos H2/H3 ---- */
function bsx_build_toc( $content ) {
	if ( ! preg_match_all( '/<h([23])[^>]*>(.*?)<\/h\1>/i', $content, $m, PREG_SET_ORDER ) ) return array( $content, array() );
	$toc = array(); $i = 0;
	$content = preg_replace_callback( '/<h([23])([^>]*)>(.*?)<\/h\1>/i', function ( $x ) use ( &$toc, &$i ) {
		$id = 'sec-' . ( ++$i );
		$toc[] = array( 'id' => $id, 'level' => (int) $x[1], 'text' => wp_strip_all_tags( $x[3] ) );
		return '<h' . $x[1] . ' id="' . $id . '"' . $x[2] . '>' . $x[3] . '</h' . $x[1] . '>';
	}, $content );
	return array( $content, $toc );
}
function bsx_render_toc( $toc ) {
	if ( ! $toc ) return;
	echo '<nav class="toc" aria-label="Sumário"><p class="toc__title">Neste artigo</p><ul>';
	foreach ( $toc as $t ) echo '<li class="toc__item toc__item--l' . $t['level'] . '"><a href="#' . esc_attr( $t['id'] ) . '">' . esc_html( $t['text'] ) . '</a></li>';
	echo '</ul></nav>';
}
