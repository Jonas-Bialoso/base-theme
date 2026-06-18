<?php get_header(); ?>
<main class="main">
<?php while ( have_posts() ) : the_post();
	$raw = apply_filters( 'the_content', get_the_content() );
	list( $content, $toc ) = bsx_build_toc( $raw );
	$cats = get_the_category();
	$cat_link = $cats ? get_category_link( $cats[0]->term_id ) : '#';
	$cat_name = $cats ? $cats[0]->name : 'Blog';
	$author_url = get_author_posts_url( (int) get_the_author_meta( 'ID' ) );
?>
  <article class="single">
    <header class="single-hero">
      <div class="shell single-hero__shell">
        <a class="single-hero__tag" href="<?php echo esc_url( $cat_link ); ?>"><?php echo esc_html( $cat_name ); ?></a>
        <h1 class="single-hero__title"><?php the_title(); ?></h1>
        <p class="single-hero__meta">Por <a href="<?php echo esc_url( $author_url ); ?>"><?php the_author(); ?></a> &middot; <?php echo esc_html( get_the_date() ); ?></p>
        <?php if ( has_post_thumbnail() ) : ?><div class="single-hero__media"><?php the_post_thumbnail( 'large' ); ?></div><?php endif; ?>
      </div>
    </header>

    <div class="shell single-body">
      <?php bsx_render_toc( $toc ); ?>
      <div class="rich single-content"><?php echo $content; ?></div>
    </div>

    <section class="shell single-related">
      <h2 class="section-title">Conteúdos relacionados</h2>
      <div class="post-grid"><?php bsx_render_related_cards( get_the_ID(), 3 ); ?></div>
    </section>
  </article>
<?php endwhile; ?>
</main>
<?php get_footer(); ?>
