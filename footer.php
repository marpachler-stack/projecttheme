
  </div><!-- #content -->

  <?php if ( ! empty( $args['know_how'] ) || ! empty( $args['welcome_design'] ) || ! empty($args['equipment_design']) || ! empty($args['inspiration_design']) ) : ?>
    <?php get_template_part( 'template-parts/components/know-how-footer', null, $args ); ?>
  <?php elseif (empty($args['starting_design'])) : ?>
  <footer id="colophon" class="site-footer">
    <div class="footer-content container-lg">
      <div class="footer-logo">
        <?php
        $logo_path = get_template_directory() . '/assets/images/logo.png';
        if ( file_exists( $logo_path ) ) :
          ?>
          <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/logo.png' ); ?>" alt="<?php esc_attr_e( 'Logo', 'textdomaintomodify' ); ?>" width="812" height="768">
        <?php endif; ?>
      </div>
      <?php wp_nav_menu( array( 'theme_location' => 'menu-footer', 'menu_id' => 'menu-footer' ) ); ?>
      <div class="footer-text">
        <p> &copy; Tanja Kobler</p>
        <nav class="footer-legal-links" aria-label="Legal information">
          <a href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>">Privacy policy</a>
          <a href="<?php echo esc_url( home_url( '/legal-notice/' ) ); ?>">Legal notice</a>
        </nav>
      </div>
    </div>
  </footer><!-- #colophon -->
  <?php endif; ?>
</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>
