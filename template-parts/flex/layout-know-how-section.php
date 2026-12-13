<?php
/**
 * Reusable Know How section.
 */
$variants = [
  'intro' => ['tabletop-party', 'tabletop-map', 'tabletop-setup'],
  'classes' => ['classes'],
  'races' => ['races-dragonborn', 'races-adventurer'],
  'combat' => ['combat'],
  'roleplay' => ['roleplay'],
];

$variant = get_sub_field('variant');
$variant = isset($variants[$variant]) ? $variant : 'intro';
$heading = get_sub_field('heading');
$text = get_sub_field('text', false);
$reminder = 'combat' === $variant ? get_sub_field('reminder', false) : '';
$links = array_filter(array_column(get_sub_field('resources') ?: [], 'link'), static function ($link) {
  return !empty($link['url']) && !empty($link['title']);
});
$heading_id = wp_unique_id('know-how-' . $variant . '-');
$heading_tag = is_page('know-how') && 1 === (int) get_row_index() ? 'h1' : 'h2';

$alt_text = [
  'tabletop-party' => 'Players gathered around a tabletop game',
  'tabletop-map' => 'Miniatures on a tabletop battle map',
  'tabletop-setup' => 'Dice and a Dungeon Master’s screen',
];
$images = [];
foreach ($variants[$variant] as $index => $slot) {
  $id = (int) get_sub_field('image_' . ($index + 1));
  $attributes = [
    'class' => 'know-how-art know-how-art--' . $slot,
    'loading' => 'lazy',
  ];
  $alt = get_post_meta($id, '_wp_attachment_image_alt', true);
  $attributes['alt'] = isset($alt_text[$slot]) ? ($alt ?: $alt_text[$slot]) : '';
  $image = wp_get_attachment_image($id, 'large', false, $attributes);
  if ($image) {
    $images[] = $image;
  }
}
$artwork_wrapper = [
  'intro' => 'know-how-gallery',
  'races' => 'know-how-races-art',
  'combat' => 'know-how-combat-extra',
][$variant] ?? '';
?>
<section class="know-how-section know-how-<?php echo esc_attr($variant); ?>" aria-labelledby="<?php echo esc_attr($heading_id); ?>">
  <div class="know-how-paper know-how-panel<?php echo in_array($variant, ['combat', 'roleplay'], true) ? ' know-how-article' : ''; ?>">
    <<?php echo $heading_tag; ?> id="<?php echo esc_attr($heading_id); ?>"><?php echo esc_html($heading); ?></<?php echo $heading_tag; ?>>
    <?php echo wp_kses_post($text); ?>
  </div>

  <?php if ($artwork_wrapper && ($reminder || $images)) : ?>
    <div class="<?php echo esc_attr($artwork_wrapper); ?>">
      <?php if ($reminder) : ?>
        <aside class="know-how-paper know-how-reminder"><?php echo wp_kses_post($reminder); ?></aside>
      <?php endif; ?>
      <?php echo implode('', $images); ?>
    </div>
  <?php else : ?>
    <?php echo implode('', $images); ?>
  <?php endif; ?>

  <?php if ($links) : ?>
    <div class="know-how-resources">
      <h3 class="know-how-paper"><span><?php echo esc_html(get_sub_field('links_heading') ?: 'Links'); ?></span></h3>
      <ul>
        <?php foreach ($links as $link) : ?>
          <li><a class="know-how-paper" href="<?php echo esc_url($link['url']); ?>"<?php if ('_blank' === ($link['target'] ?? '')) echo ' target="_blank" rel="noopener"'; ?>><?php echo esc_html($link['title']); ?></a></li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>
</section>
