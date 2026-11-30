<?php
/**
 * Homepage / Welcome.
 */
$title = get_sub_field('title') ?: __('Welcome to the world of DnD!', 'textdomaintomodify');
$text = get_sub_field('text');
$asset_folder = '/assets/images/';
$image = static function ($field, $fallback, $attributes) use ($asset_folder) {
  $attributes['alt'] = '';
  $markup = wp_get_attachment_image((int) get_sub_field($field), 'full', false, $attributes);
  if ($markup) {
    echo $markup;
    return;
  }
  printf('<img src="%s" alt="" class="%s">', esc_url(get_theme_file_uri($asset_folder . $fallback)), esc_attr($attributes['class'] ?? ''));
};
$destinations = [
  'know-how' => __('Know how', 'textdomaintomodify'),
  'equipment' => __('Equipment', 'textdomaintomodify'),
  'inspiration' => __('Inspiration', 'textdomaintomodify'),
];
?>
<div class="homepage-desktop">
  <?php $image('background_image', 'welcome/doors.png', [
    'class' => 'homepage-desktop__doors',
    'sizes' => '(max-width: 767px) 149vw, (max-width: 1440px) 109vw, 1561px',
    'fetchpriority' => 'high',
    'loading' => 'eager',
  ]); ?>
  <article class="homepage-desktop__panel">
    <?php $image('parchment_image', 'know-how/parchment.webp', [
      'class' => 'homepage-desktop__parchment',
      'sizes' => '(max-width: 767px) 78vw, (max-width: 1440px) 72vw, 1028px',
    ]); ?>
    <h1 class="homepage-desktop__title"><?php echo esc_html($title); ?></h1>
    <?php $image('key_image', 'know-how/footer-mark.png', ['class' => 'homepage-desktop__emblem', 'sizes' => '118px', 'loading' => 'lazy']); ?>
    <?php if ($text) : ?>
      <div class="homepage-desktop__text rte"><?php echo wp_kses_post($text); ?></div>
    <?php endif; ?>
  </article>

  <nav class="homepage-desktop__nav" aria-label="<?php esc_attr_e('Explore Dungeons & Dragons', 'textdomaintomodify'); ?>">
    <?php foreach ($destinations as $slug => $label) :
      $field_prefix = str_replace('-', '_', $slug);
      $link = get_sub_field($field_prefix . '_link');
      $url = $link['url'] ?? home_url('/' . $slug . '/');
      $label = ($link['title'] ?? '') ?: $label;
      ?>
      <a class="homepage-desktop__link homepage-desktop__link--<?php echo esc_attr($slug); ?>" href="<?php echo esc_url($url); ?>"<?php if ('_blank' === ($link['target'] ?? '')) echo ' target="_blank" rel="noopener"'; ?>>
        <?php $image($field_prefix . '_icon', 'welcome/' . $slug . '.png', ['sizes' => '(max-width: 767px) 17vw, 131px']); ?>
        <span><?php echo esc_html($label); ?></span>
      </a>
    <?php endforeach; ?>
  </nav>
</div>
