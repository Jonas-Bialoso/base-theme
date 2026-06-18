<?php /* Template Name: Legal (com sumário) */ get_header(); ?>
<main class="main">
<?php while ( have_posts() ) : the_post();
	list( $content, $toc ) = bsx_build_toc( apply_filters( 'the_content', get_the_content() ) );
?>
  <div class="shell legal">
    <header class="legal-hero"><h1 class="legal-hero__title"><?php the_title(); ?></h1></header>
    <div class="legal-body">
      <?php bsx_render_toc( $toc ); ?>
      <div class="rich legal-content"><?php echo $content; ?></div>
    </div>
  </div>
<?php endwhile; ?>
</main>
<?php get_footer(); ?>
