<?php
/** Template: Default Page */
$page_args = [];
$page_id = get_queried_object_id();
$modules = (array) get_post_meta($page_id, 'page_modules', true);
if (is_page('startseite') && in_array('starting_page_desktop', $modules, true)) {
  $page_args['starting_design'] = true;
}
if (is_page(['equipment', 'inspiration'])) {
  $design = is_page('equipment') ? 'equipment' : 'inspiration';
  foreach ($modules as $index => $layout) {
    if ($design . '_section' === $layout) {
      $page_args[$design . '_design'] = true;
      if ('intro' === get_post_meta($page_id, 'page_modules_' . $index . '_variant', true)) {
        $page_args['contact_email'] = get_post_meta($page_id, 'page_modules_' . $index . '_contact_email', true);
        break;
      }
    }
  }
}
if (is_page('about-us')) {
  $welcome_index = array_search('homepage_desktop', $modules, true);
  if (false !== $welcome_index) {
    $page_args['welcome_design'] = true;
    $page_args['contact_email'] = get_post_meta($page_id, 'page_modules_' . $welcome_index . '_contact_email', true);
  }
}
// Legal pages use the same icon navigation and illustrated footer as the
// site's Know How pages, while keeping their own regular page content.
if (is_page(['privacy-policy', 'legal-notice'])) {
  $page_args['know_how'] = true;
  $page_args['active'] = 'legal';
  $page_args['legal_page'] = true;
}
if (is_page('legal-notice')) {
  $page_args['legal_notice_page'] = true;
}
get_header(null, $page_args); ?>

<main id="main" class="site-main">
  <?php
  if (have_posts()) : while (have_posts()) : the_post();

    // ACF Flexible Content vorhanden?
    if (function_exists('have_rows') && have_rows('page_modules')) {
      // Rendert alle Module der Seite
      get_template_part('templates/render', 'page-modules');
    } else {
      // Fallback: klassischer Editor-Inhalt
      echo '<section class="section py-5"><div class="container-lg">';
        the_title('<h1 class="mb-4">','</h1>');
        the_content();
      echo '</div></section>';
    }

  endwhile; endif;
  ?>
</main>

<?php get_footer(null, $page_args); ?>
