<?php get_header(); $bsx_author = get_queried_object(); ?>
<main class="main">
  <div class="shell archive">
    <h1 class="archive-title">Por <?php echo esc_html( $bsx_author ? $bsx_author->display_name : '' ); ?></h1>
    <?php if ( have_posts() ) { bsx_archive_grid(); the_posts_pagination( array( 'mid_size' => 1 ) ); } else { echo '<p>Este autor ainda não publicou.</p>'; } ?>
  </div>
</main>
<?php get_footer(); ?>
