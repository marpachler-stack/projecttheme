<?php
/**
 * Template Name: Know How
 */

$page_id = get_queried_object_id();
if (function_exists('have_rows') && in_array('know_how_section', (array) get_post_meta($page_id, 'page_modules', true), true)) {
  get_header(null, ['know_how' => true]);
  ?>
  <main id="main" class="know-how">
    <?php get_template_part('templates/render', 'page-modules'); ?>
  </main>
  <?php
  get_footer(null, ['know_how' => true]);
  return;
}

$page_text = static function ($field) use ($page_id) {
  return (string) get_post_meta($page_id, 'know_how_' . $field, true);
};

$asset_base = get_theme_file_uri('/assets/images/know-how/');
$artwork = static function ($name, $alt = '') use ($asset_base, $page_id) {
  $field = 'know_how_' . str_replace('-', '_', $name);
  $attachment_id = (int) get_post_meta($page_id, $field, true);
  $attributes = [
    'class' => 'know-how-art know-how-art--' . $name,
    'loading' => 'lazy',
    'decoding' => 'async',
  ];
  if ('' === $alt) {
    $attributes['alt'] = '';
  } elseif ('' === trim((string) get_post_meta($attachment_id, '_wp_attachment_image_alt', true))) {
    $attributes['alt'] = $alt;
  }

  $image = $attachment_id ? wp_get_attachment_image($attachment_id, 'full', false, $attributes) : '';
  if ($image) {
    echo $image;
    return;
  }

  ?>
  <img class="know-how-art know-how-art--<?php echo esc_attr($name); ?>"
    src="<?php echo esc_url($asset_base . $name . '.png'); ?>" alt="<?php echo esc_attr($alt); ?>"
    loading="lazy" decoding="async">
  <?php
};

$render_resources = static function ($topic) use ($page_id, $page_text) {
  $rows = function_exists('get_field') ? get_field('know_how_' . $topic . '_resources', $page_id) : [];
  $links = array_filter(array_column($rows ?: [], 'link'), static function ($link) {
    return ! empty($link['url']) && ! empty($link['title']);
  });
  if (! $links) {
    return;
  }
  ?>
  <div class="know-how-resources">
    <h3 class="know-how-paper"><span><?php echo esc_html($page_text('links_heading')); ?></span></h3>
    <ul>
      <?php foreach ($links as $link) : ?>
        <li>
          <a class="know-how-paper" href="<?php echo esc_url($link['url']); ?>"<?php if ('_blank' === ($link['target'] ?? '')) echo ' target="_blank" rel="noopener"'; ?>><?php echo esc_html($link['title']); ?></a>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
  <?php
};

get_header(null, ['know_how' => true]);
?>

<main id="main" class="know-how">
  <section class="know-how-section know-how-intro" aria-labelledby="know-how-intro">
    <div class="know-how-paper know-how-panel">
      <h1 id="know-how-intro"><?php echo esc_html($page_text('intro_heading')); ?></h1>
      <?php echo wp_kses_post($page_text('intro_text')); ?>
    </div>
    <div class="know-how-gallery">
      <?php
      $artwork('tabletop-party', 'Players gathered around a tabletop game');
      $artwork('tabletop-map', 'Miniatures on a tabletop battle map');
      $artwork('tabletop-setup', 'Dice and a Dungeon Master’s screen');
      ?>
    </div>
    <?php $render_resources('intro'); ?>
  </section>

  <section class="know-how-section know-how-classes" aria-labelledby="know-how-classes">
    <div class="know-how-paper know-how-panel">
      <h2 id="know-how-classes"><?php echo esc_html($page_text('classes_heading')); ?></h2>
      <?php echo wp_kses_post($page_text('classes_text')); ?>
    </div>
    <?php $artwork('classes'); ?>
    <?php $render_resources('classes'); ?>
  </section>

  <section class="know-how-section know-how-races" aria-labelledby="know-how-races">
    <div class="know-how-paper know-how-panel">
      <h2 id="know-how-races"><?php echo esc_html($page_text('races_heading')); ?></h2>
      <?php echo wp_kses_post($page_text('races_text')); ?>
    </div>
    <div class="know-how-races-art">
      <?php $artwork('races-dragonborn'); ?>
      <?php $artwork('races-adventurer'); ?>
    </div>
    <?php $render_resources('races'); ?>
  </section>

  <section class="know-how-section know-how-combat" aria-labelledby="know-how-combat">
    <div class="know-how-paper know-how-panel know-how-article">
      <h2 id="know-how-combat"><?php echo esc_html($page_text('combat_heading')); ?></h2>
      <?php echo wp_kses_post($page_text('combat_text')); ?>
    </div>
    <div class="know-how-combat-extra">
      <aside class="know-how-paper know-how-reminder">
        <?php echo wp_kses_post($page_text('combat_reminder')); ?>
      </aside>
      <?php $artwork('combat'); ?>
    </div>
    <?php $render_resources('combat'); ?>
  </section>

  <section class="know-how-section know-how-roleplay" aria-labelledby="know-how-roleplay">
    <div class="know-how-paper know-how-panel know-how-article">
      <h2 id="know-how-roleplay"><?php echo esc_html($page_text('roleplay_heading')); ?></h2>
      <?php echo wp_kses_post($page_text('roleplay_text')); ?>
    </div>
    <?php $artwork('roleplay'); ?>
    <?php $render_resources('roleplay'); ?>
  </section>
</main>

<?php get_footer(null, ['know_how' => true]); ?>
