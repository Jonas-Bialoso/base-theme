<?php get_header(); ?>
<main class="main">
  <div class="shell archive">
    <h1 class="archive-title"><?php single_cat_title( 'Categoria: ' ); ?></h1>
    <?php if ( have_posts() ) { bsx_archive_grid(); the_posts_pagination( array( 'mid_size' => 1 ) ); } else { echo '<p>Sem posts nesta categoria.</p>'; } ?>
  </div>
</main>
<?php get_footer(); ?>
