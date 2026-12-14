<?php
$contact_email = sanitize_email($args['contact_email'] ?? 'marie.pachler@gmail.com');
$dark = !empty($args['inspiration_design']);
$social_icons = [
  'instagram' => 'Instagram',
  'twitch' => 'Twitch',
  'twitter' => 'Twitter',
];
$social_urls = [];
$footer_menus = get_nav_menu_locations();

if (! empty($footer_menus['menu-footer'])) {
  foreach (wp_get_nav_menu_items($footer_menus['menu-footer']) ?: [] as $item) {
    $host = strtolower((string) wp_parse_url($item->url, PHP_URL_HOST));
    $host = preg_replace('/^www\./', '', $host);
    if ('x.com' === $host) {
      $host = 'twitter.com';
    }
    $network = explode('.', $host)[0];
    if (isset($social_icons[$network]) && in_array($host, [$network . '.com', 'twitch.tv'], true)) {
      $social_urls[$network] = $item->url;
    }
  }
}
?>
<footer id="colophon" class="know-how-footer">
  <?php if ($contact_email) : ?>
    <a class="know-how-email" href="<?php echo esc_url('mailto:' . $contact_email); ?>"><?php echo esc_html($contact_email); ?></a>
  <?php endif; ?>
  <div class="know-how-footer-center">
    <a class="footer-legal-link" href="<?php echo esc_url(home_url('/privacy-policy/')); ?>">Privacy policy</a>
    <a class="know-how-footer-home" href="<?php echo esc_url(home_url('/')); ?>">
      <img src="<?php echo esc_url(get_theme_file_uri($dark ? '/assets/images/inspiration/footer-dragon.webp' : '/assets/images/know-how/footer-mark.png')); ?>" alt="Home">
    </a>
    <a class="footer-legal-link" href="<?php echo esc_url(home_url('/legal-notice/')); ?>">Legal notice</a>
  </div>
  <div class="know-how-social">
    <?php foreach ($social_icons as $network => $label) : ?>
      <?php if (isset($social_urls[$network])) : ?>
        <a href="<?php echo esc_url($social_urls[$network]); ?>">
      <?php endif; ?>
      <picture>
        <?php if ($dark || !empty($args['equipment_design'])) : ?>
          <source media="(max-width: 767px)" srcset="<?php echo esc_url(get_theme_file_uri('/assets/images/' . ($dark ? 'inspiration' : 'equipment') . '/' . $network . '-mobile.svg')); ?>">
        <?php endif; ?>
        <img src="<?php echo esc_url(get_theme_file_uri('/assets/images/' . ($dark ? 'inspiration' : 'know-how') . '/' . $network . '.svg')); ?>"
          alt="<?php echo esc_attr($label); ?>" width="48" height="48">
      </picture>
      <?php if (isset($social_urls[$network])) : ?>
        </a>
      <?php endif; ?>
    <?php endforeach; ?>
  </div>
</footer>
