<?php
/**
 * Starting Page / Desktop and Mobile.
 */
$title = get_sub_field('title') ?: __('Ready to unlock the world of DnD?', 'textdomaintomodify');
$text = get_sub_field('text') ?: __('Then click on the key!', 'textdomaintomodify');
$assets = '/assets/images/starting-page/';
$door = wp_get_attachment_image((int) get_sub_field('background_image'), 'full', false, [
  'class' => 'starting-page-desktop__doors',
  'sizes' => '(max-width: 767px) 176vw, (max-width: 1440px) 128vw, 1838px',
  'alt' => '',
  'loading' => 'eager',
  'fetchpriority' => 'high',
]);
$paper = wp_get_attachment_image((int) get_sub_field('parchment_image'), 'full', false, [
  'class' => 'starting-page-desktop__parchment',
  'sizes' => '(max-width: 767px) 79vw, (max-width: 1440px) 70vw, 1001px',
  'alt' => '',
]);
$key_id = (int) get_sub_field('key_image');
$key = wp_get_attachment_url($key_id) ?: get_theme_file_uri($assets . 'key-desktop.svg');
$mobile_key = wp_get_attachment_url((int) get_sub_field('mobile_key_image'));
if (!$mobile_key && !$key_id) {
  $mobile_key = get_theme_file_uri($assets . 'key-mobile.svg');
}
$link = get_sub_field('key_link');
$url = $link['url'] ?? home_url('/about-us/');
$label = ($link['title'] ?? '') ?: __('Unlock the door and continue to the Welcome page', 'textdomaintomodify');
$heading = is_page('startseite') && 1 === (int) get_row_index() ? 'h1' : 'h2';
?>
<div class="starting-page-desktop">
  <?php if ($door) : ?>
    <?php echo $door; ?>
  <?php else : ?>
    <img class="starting-page-desktop__doors" src="<?php echo esc_url(get_theme_file_uri($assets . 'doors.png')); ?>" alt="" fetchpriority="high">
  <?php endif; ?>

  <article class="starting-page-desktop__panel">
    <?php if ($paper) : ?>
      <?php echo $paper; ?>
    <?php else : ?>
      <img class="starting-page-desktop__parchment" src="<?php echo esc_url(get_theme_file_uri('/assets/images/know-how/parchment.webp')); ?>" alt="">
    <?php endif; ?>
    <<?php echo $heading; ?> class="starting-page-desktop__title"><?php echo esc_html($title); ?></<?php echo $heading; ?>>
    <div class="starting-page-desktop__text"><?php echo wp_kses_post($text); ?></div>
    <a class="starting-page-desktop__key" href="<?php echo esc_url($url); ?>" aria-label="<?php echo esc_attr($label); ?>"<?php if ('_blank' === ($link['target'] ?? '')) echo ' target="_blank" rel="noopener"'; ?>>
      <picture>
        <?php if ($mobile_key) : ?>
          <source media="(max-width: 767px)" srcset="<?php echo esc_url($mobile_key); ?>">
        <?php endif; ?>
        <img class="starting-page-desktop__key-image" src="<?php echo esc_url($key); ?>" alt="">
      </picture>
    </a>
  </article>
</div>
