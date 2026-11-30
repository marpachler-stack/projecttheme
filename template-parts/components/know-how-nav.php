<?php
$current_page = get_queried_object_id();
$active = $args['active'] ?? 'know-how';
$items = [
  ['Home', 'home', 'home' === $active ? get_permalink($current_page) : home_url('/')],
  ['Know How', 'know-how', 'know-how' === $active ? get_permalink($current_page) : home_url('/know-how/')],
  ['Equipment', 'equipment', home_url('/equipment/')],
  ['Inspiration', 'inspiration', home_url('/inspiration/')],
];
?>
<header id="masthead" class="know-how-header">
  <nav aria-label="Main navigation">
    <?php foreach ($items as [$label, $icon, $url]) : ?>
      <a href="<?php echo esc_url($url); ?>"<?php if ($active === $icon) echo ' aria-current="page"'; ?><?php if (!empty($args['dark'])) echo ' aria-label="' . esc_attr($label) . '"'; ?>>
        <?php if (!empty($args['dark'])) : ?>
          <span class="inspiration-nav-icon inspiration-nav-icon--<?php echo esc_attr($icon); ?>" aria-hidden="true">
            <img src="<?php echo esc_url(get_theme_file_uri('/assets/images/inspiration/nav-' . ('know-how' === $icon ? 'know-how' : 'icons') . '.webp')); ?>" alt="">
          </span>
        <?php else : ?>
        <img class="know-how-nav-<?php echo esc_attr($icon); ?>"
          src="<?php echo esc_url(get_theme_file_uri('/assets/images/know-how/nav-' . $icon . '.png')); ?>"
          alt="<?php echo esc_attr($label); ?>">
        <?php endif; ?>
      </a>
    <?php endforeach; ?>
  </nav>
</header>
