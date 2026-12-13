<?php
/**
 * Equipment sections and resource links.
 */
$slots = [
  'intro' => [],
  'starter' => ['starter-kit', 'dice-bowl', 'dice-spread'],
  'optional' => ['horned-portrait', 'tiefling', 'die-round', 'die-poly', 'die-square', 'die-crop'],
  'glossary' => ['tavern'],
  'downloads' => [],
];
$variant = get_sub_field('variant');
$variant = isset($slots[$variant]) ? $variant : 'intro';
$paper = wp_get_attachment_image_url((int) get_sub_field('parchment'), 'full')
  ?: get_theme_file_uri('/assets/images/know-how/parchment.webp');
$paper_style = '--equipment-paper: url("' . esc_url_raw($paper) . '")';

if ('downloads' === $variant) :
  $links = array_filter(array_column(get_sub_field('links') ?: [], 'link'), static function ($link) {
    return !empty($link['url']) && !empty($link['title']);
  });
  if (!$links) {
    return;
  }
  ?>
  <nav class="equipment-section equipment-downloads" aria-label="<?php esc_attr_e('Equipment resources', 'textdomaintomodify'); ?>"
    style="<?php echo esc_attr($paper_style); ?>">
    <ul>
      <?php foreach ($links as $link) : ?>
        <li><a class="equipment-paper" href="<?php echo esc_url($link['url']); ?>"<?php if ('_blank' === ($link['target'] ?? '')) echo ' target="_blank" rel="noopener"'; ?>><?php echo esc_html($link['title']); ?></a></li>
      <?php endforeach; ?>
    </ul>
  </nav>
  <?php return;
endif;

$heading = wp_unique_id('equipment-heading-');
$heading_tag = is_page('equipment') && 1 === (int) get_row_index() ? 'h1' : 'h2';
$artwork = array_column(get_sub_field('artwork') ?: [], 'image', 'slot');
$render_art = static function ($slot) use ($artwork) {
  if ('horned-portrait' === $slot) {
    $image = sprintf(
      '<img src="%s" alt="" loading="lazy" decoding="async">',
      esc_url(get_theme_file_uri('/assets/images/equipment/horned-portrait.svg'))
    );
  } else {
    $id = (int) ($artwork[$slot] ?? 0);
    $image = wp_get_attachment_image($id, 'full', false, [
      'alt' => in_array($slot, ['starter-kit', 'dice-bowl'], true) ? get_post_meta($id, '_wp_attachment_image_alt', true) : '',
      'loading' => 'lazy',
      'sizes' => '(max-width: 767px) 85vw, (max-width: 1440px) 75vw, 1080px',
    ]);
  }
  if ($image) {
    printf('<div class="equipment-art equipment-art--%s">%s</div>', esc_attr($slot), $image);
  }
};
?>
<section class="equipment-section equipment-<?php echo esc_attr($variant); ?>" aria-labelledby="<?php echo esc_attr($heading); ?>"
  style="<?php echo esc_attr($paper_style); ?>">
  <div class="equipment-paper equipment-panel">
    <<?php echo $heading_tag; ?> id="<?php echo esc_attr($heading); ?>"><?php echo esc_html(get_sub_field('title')); ?></<?php echo $heading_tag; ?>>
    <div class="equipment-copy"><?php echo wp_kses_post(get_sub_field('text', false)); ?></div>
    <?php if ('starter' === $variant) $render_art('starter-kit'); ?>
  </div>
  <?php foreach ($slots[$variant] as $slot) {
    if ('starter-kit' !== $slot) $render_art($slot);
  } ?>
</section>
