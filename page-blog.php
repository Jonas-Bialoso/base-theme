<?php /* Template Name: Blog */ get_header(); ?>
<main class="main">
  <div class="shell blog">
    <div class="blog__head">
      <h1 class="blog__title"><?php the_title(); ?></h1>
      <div class="blog-filters">
        <form class="blog-filters__search" role="search">
          <input type="search" id="blogSearch" placeholder="Pesquisar" aria-label="Pesquisar conteúdos">
        </form>
        <div class="blog-filters__group">
          <div class="blog-dd" data-dd="cat">
            <button class="blog-filters__pill" type="button" aria-haspopup="listbox" aria-expanded="false" data-dd-toggle><span data-dd-label>Categorias</span></button>
            <ul class="blog-dd__menu" role="listbox" aria-label="Filtrar por categoria">
              <li role="option" data-value="" class="is-active">Todas</li>
              <?php foreach ( get_categories( array( 'hide_empty' => true, 'exclude' => array( (int) get_option( 'default_category' ) ) ) ) as $c ) : ?>
                <li role="option" data-value="<?php echo esc_attr( $c->slug ); ?>"><?php echo esc_html( $c->name ); ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
          <div class="blog-dd" data-dd="sort">
            <button class="blog-filters__pill" type="button" aria-haspopup="listbox" aria-expanded="false" data-dd-toggle><span data-dd-label>Ordenar</span></button>
            <ul class="blog-dd__menu blog-dd__menu--right" role="listbox" aria-label="Ordenar">
              <li role="option" data-value="recent" class="is-active">Mais recentes</li>
              <li role="option" data-value="old">Mais antigos</li>
              <li role="option" data-value="az">A–Z</li>
            </ul>
          </div>
        </div>
      </div>
    </div>

    <?php $bq = bsx_blog_wp_query( 1 ); ?>
    <div class="post-grid" id="blogGrid" data-reveal
         data-ajax="<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>"
         data-nonce="<?php echo esc_attr( wp_create_nonce( 'bsx_blog' ) ); ?>"><?php echo bsx_blog_grid_html( $bq ); ?></div>
    <div id="blogPager"><?php echo bsx_blog_pager_html( $bq, 1 ); ?></div>
  </div>
</main>
<?php get_footer(); ?>
