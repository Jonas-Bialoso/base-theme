<?php get_header(); ?>

<main class="main">

  <section class="hero" data-reveal>
    <div class="shell hero__shell">
      <h1 class="hero__title"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></h1>
      <p class="hero__lede"><?php echo esc_html( get_bloginfo( 'description' ) ?: 'Edite esta chamada na home (front-page.php) ou via Customizer.' ); ?></p>
      <div class="hero__actions">
        <a <?php bsx_link_attrs( 'btn_primary_url' ); ?> class="btn btn--primary"><span><?php echo esc_html( bsx_opt( 'btn_primary_label', 'Fale conosco' ) ); ?></span><span class="btn__icon"><?php echo bsx_arrow_svg(); ?></span></a>
        <a <?php bsx_link_attrs( 'btn_secondary_url' ); ?> class="btn btn--ghost"><?php echo esc_html( bsx_opt( 'btn_secondary_label', 'Saiba mais' ) ); ?></a>
      </div>
    </div>
  </section>

  <?php if ( get_posts( array( 'post_type' => 'bsx_logo', 'numberposts' => 1, 'fields' => 'ids' ) ) ) : ?>
  <section class="logos" data-reveal>
    <div class="shell logos__row"><?php bsx_render_logos(); ?></div>
  </section>
  <?php endif; ?>

  <section class="home-blog" data-reveal>
    <div class="shell">
      <div class="section-head">
        <h2 class="section-title">Últimos conteúdos</h2>
        <a class="section-more" href="<?php echo esc_url( home_url( '/blog/' ) ); ?>">Ver todos</a>
      </div>
      <?php bsx_blog_grid( 3 ); ?>
    </div>
  </section>

  <?php if ( get_posts( array( 'post_type' => 'bsx_testimonial', 'numberposts' => 1, 'fields' => 'ids' ) ) ) : ?>
  <section class="home-testi" data-reveal>
    <div class="shell">
      <h2 class="section-title">Depoimentos</h2>
      <?php bsx_render_testimonials(); ?>
    </div>
  </section>
  <?php endif; ?>

  <section class="cta" data-reveal>
    <div class="shell cta__inner">
      <h2 class="cta__title">Pronto para começar?</h2>
      <a <?php bsx_link_attrs( 'btn_primary_url' ); ?> class="btn btn--primary"><span><?php echo esc_html( bsx_opt( 'btn_primary_label', 'Fale conosco' ) ); ?></span><span class="btn__icon"><?php echo bsx_arrow_svg(); ?></span></a>
    </div>
  </section>

</main>

<?php get_footer(); ?>
