<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>
<footer class="site-footer" id="contato">
  <div class="site-footer__inner">
    <div class="site-footer__brand">
      <p class="site-footer__name"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></p>
      <?php if ( $d = bsx_opt( 'address' ) ) echo '<p class="site-footer__addr">' . nl2br( esc_html( $d ) ) . '</p>'; ?>
      <?php bsx_render_socials( 'bsx-socials' ); ?>
    </div>

    <div class="site-footer__col">
      <h4>Institucional</h4>
      <?php wp_nav_menu( array( 'theme_location' => 'primary', 'container' => false, 'menu_class' => 'site-footer__menu', 'fallback_cb' => 'bsx_nav_fallback', 'depth' => 1 ) ); ?>
    </div>

    <div class="site-footer__col">
      <h4>Blog</h4>
      <div class="site-footer__links"><?php bsx_footer_categories(); ?></div>
    </div>

    <div class="site-footer__col">
      <h4>Contato</h4>
      <div class="site-footer__links">
        <?php if ( $p = bsx_opt( 'phone' ) ) echo '<a href="tel:' . esc_attr( preg_replace( '/\D/', '', $p ) ) . '">' . esc_html( $p ) . '</a>'; ?>
        <?php if ( $e = bsx_opt( 'email' ) ) echo '<a href="mailto:' . esc_attr( $e ) . '">' . esc_html( $e ) . '</a>'; ?>
        <?php if ( $w = bsx_opt( 'whatsapp' ) ) echo '<a href="https://wa.me/' . esc_attr( preg_replace( '/\D/', '', $w ) ) . '" target="_blank" rel="noopener">WhatsApp</a>'; ?>
      </div>
    </div>
  </div>

  <div class="site-footer__credits">
    <span>&copy; <?php echo esc_html( gmdate( 'Y' ) . ' ' . get_bloginfo( 'name' ) ); ?>. Todos os direitos reservados.</span>
    <a href="<?php echo esc_url( home_url( '/politica-de-privacidade/' ) ); ?>">Política de Privacidade</a>
  </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
