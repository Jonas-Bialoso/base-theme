<?php get_header(); ?>
<main class="main">
  <div class="shell page">
    <?php while ( have_posts() ) : the_post(); ?>
      <article class="page-article">
        <h1 class="page-title"><?php the_title(); ?></h1>
        <div class="rich"><?php the_content(); ?></div>
      </article>
    <?php endwhile; ?>
  </div>
</main>
<?php get_footer(); ?>
