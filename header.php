<!DOCTYPE HTML>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="profile" href="http://gmpg.org/xfn/11">
  <link rel="stylesheet" href="https://use.typekit.net/bpp0nkk.css">
    <?php wp_head(); ?>
</head>

<body <?php body_class( ! empty( $args['welcome_design'] ) ? 'welcome-page' : ( ! empty( $args['know_how'] ) ? 'know-how-page' : '' ) ); ?>>
<?php wp_body_open(); ?>
<?php if ( ! empty( $args['know_how'] ) || ! empty( $args['welcome_design'] ) ) : ?>
  <a class="project-skip-link visually-hidden-focusable" href="#main"><?php esc_html_e( 'Skip to content', 'textdomaintomodify' ); ?></a>
<?php endif; ?>
<div id="page" class="site">

  <?php if ( ! empty( $args['know_how'] ) || ! empty( $args['welcome_design'] ) ) : ?>
    <?php get_template_part( 'template-parts/components/know-how-nav', null, ['active' => ! empty( $args['welcome_design'] ) ? 'home' : 'know-how'] ); ?>
  <?php else : ?>
  <header id="masthead" class="site-header">
    <div class="site-branding">
      <?php get_template_part( 'template-parts/components/logo' ); ?>

    </div><!-- .site-branding -->

    <nav id="site-navigation" class="main-navigation">
        <button
          class="menu-toggle"
          type="button"
          aria-controls="menu-main"
          aria-expanded="false"
        >
          <span class="menu-toggle-label"><?php esc_html_e( 'Menu', 'textdomaintomodify' ); ?></span>
          <span class="menu-toggle-icon" aria-hidden="true">
            <span></span>
            <span></span>
            <span></span>
          </span>
        </button>
        <?php
        wp_nav_menu(
          array(
            'theme_location' => 'menu-main',
            'menu_id'        => 'menu-main',
            'menu_class'     => 'main-menu',
            'container_class' => 'main-menu-container',
          )
        );
        ?>
    </nav><!-- #site-navigation -->
  </header><!-- #masthead -->
  <?php endif; ?>

  <div id="content" class="site-content">
