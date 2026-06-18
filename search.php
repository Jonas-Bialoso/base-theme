<?php get_header(); ?>
<main class="main">
  <div class="shell archive">
    <h1 class="archive-title">Resultados para &ldquo;<?php echo esc_html( get_search_query() ); ?>&rdquo;</h1>
    <?php if ( have_posts() ) { bsx_archive_grid(); the_posts_pagination( array( 'mid_size' => 1 ) ); } else { echo '<p>Nada encontrado. Tente outra busca.</p>'; } ?>
  </div>
</main>
<?php get_footer(); ?>
