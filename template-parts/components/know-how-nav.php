<?php
$current_page = get_queried_object_id();
$items = [
  ['Home', 'home', home_url('/')],
  ['Know How', 'know-how', get_permalink($current_page)],
  ['Equipment', 'equipment', home_url('/equipment/')],
  ['Inspiration', 'inspiration', home_url('/inspiration/')],
];
?>
<header id="masthead" class="know-how-header">
  <nav aria-label="Main navigation">
    <?php foreach ($items as [$label, $icon, $url]) : ?>
      <a href="<?php echo esc_url($url); ?>"<?php if ('know-how' === $icon) echo ' aria-current="page"'; ?>>
        <img class="know-how-nav-<?php echo esc_attr($icon); ?>"
          src="<?php echo esc_url(get_theme_file_uri('/assets/images/know-how/nav-' . $icon . '.png')); ?>"
          alt="<?php echo esc_attr($label); ?>">
      </a>
    <?php endforeach; ?>
  </nav>
</header>
