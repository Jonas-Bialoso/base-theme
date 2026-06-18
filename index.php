<?php get_header(); ?>
<main class="main">
  <div class="shell archive">
    <h1 class="archive-title"><?php echo is_home() ? 'Blog' : get_the_archive_title(); ?></h1>
    <?php if ( have_posts() ) { bsx_archive_grid(); the_posts_pagination( array( 'mid_size' => 1 ) ); } else { echo '<p>Nada encontrado.</p>'; } ?>
  </div>
</main>
<?php get_footer(); ?>
