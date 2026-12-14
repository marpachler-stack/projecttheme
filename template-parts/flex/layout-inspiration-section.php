<?php
/**
 * Inspiration sections, galleries and campaign entries.
 */
$variants = ['intro', 'characters', 'miniatures', 'projects', 'campaign', 'recap'];
$variant = get_sub_field('variant');
$variant = in_array($variant, $variants, true) ? $variant : 'intro';
$title = get_sub_field('title');
$heading_id = wp_unique_id('inspiration-heading-');
$heading_tag = is_page('inspiration') && 1 === (int) get_row_index() ? 'h1' : 'h2';
$paper = wp_get_attachment_image_url((int) get_sub_field('parchment'), 'full')
  ?: get_theme_file_uri('/assets/images/inspiration/parchment.webp');
$frame = wp_get_attachment_image_url((int) get_sub_field('frame'), 'full')
  ?: get_theme_file_uri('/assets/images/inspiration/frame.webp');
$style = '--inspiration-paper: url("' . esc_url_raw($paper) . '"); --inspiration-frame: url("' . esc_url_raw($frame) . '")';
$cards = get_sub_field('cards') ?: [];

$render_card = static function ($card, $position, $framed) {
  $title = $card['card_title'] ?? '';
  $caption = $card['card_caption'] ?? '';
  $media_id = (int) ($card['card_media'] ?? 0);
  $image_id = (int) ($card['card_image'] ?? 0);
  $url = $media_id ? wp_get_attachment_url($media_id) : '';
  $mime = $url ? get_post_mime_type($media_id) : '';
  $caption_file = !empty($card['card_captions']) ? wp_get_attachment_url((int) $card['card_captions']) : '';
  $label_id = wp_unique_id('inspiration-card-');
  $label = ($title || $caption) ? 'aria-labelledby="' . esc_attr($label_id) . '"'
    : 'aria-label="' . esc_attr(get_the_title($media_id)) . '"';
  ?>
  <figure class="inspiration-card inspiration-card--<?php echo esc_attr($position); ?>">
    <div class="inspiration-card-visual<?php echo $framed ? ' inspiration-framed' : ''; ?>">
      <?php if ($url && str_starts_with($mime, 'video/')) :
        $poster = wp_get_attachment_image_url($image_id, 'large');
        ?>
        <video controls playsinline preload="none" <?php echo $label; ?><?php if ($poster) echo ' poster="' . esc_url($poster) . '"'; ?>>
          <source src="<?php echo esc_url($url); ?>" type="<?php echo esc_attr($mime); ?>">
          <?php if ($caption_file) : ?>
            <track kind="captions" srclang="de" label="Deutsch" src="<?php echo esc_url($caption_file); ?>">
          <?php endif; ?>
        </video>
      <?php elseif ($url && str_starts_with($mime, 'audio/')) : ?>
        <audio controls preload="none" <?php echo $label; ?>>
          <source src="<?php echo esc_url($url); ?>" type="<?php echo esc_attr($mime); ?>">
        </audio>
      <?php elseif ($image_id) : ?>
        <?php echo wp_get_attachment_image($image_id, 'large', false, [
          'loading' => 'lazy',
          'sizes' => $framed ? '(max-width: 767px) 30vw, (max-width: 1440px) 24vw, 346px' : '(max-width: 767px) 42vw, (max-width: 1440px) 34vw, 490px',
        ]); ?>
      <?php endif; ?>
    </div>
    <?php if ($title || $caption) : ?>
      <figcaption class="inspiration-paper" id="<?php echo esc_attr($label_id); ?>">
        <?php if ($title) : ?><strong><?php echo esc_html($title); ?></strong><?php endif; ?>
        <?php if ($caption) : ?><span><?php echo esc_html($caption); ?></span><?php endif; ?>
      </figcaption>
    <?php endif; ?>
  </figure>
  <?php
};
?>
<section class="inspiration-section inspiration-<?php echo esc_attr($variant); ?>"
  aria-labelledby="<?php echo esc_attr($heading_id); ?>" style="<?php echo esc_attr($style); ?>">
  <div class="inspiration-paper inspiration-panel">
    <<?php echo $heading_tag; ?> id="<?php echo esc_attr($heading_id); ?>"><?php echo esc_html($title); ?></<?php echo $heading_tag; ?>>
    <div class="inspiration-copy"><?php echo wp_kses_post(get_sub_field('text', false)); ?></div>
  </div>

  <?php if (in_array($variant, ['characters', 'miniatures'], true) && $cards) :
    $groups = array_chunk($cards, 6);
    ?>
    <div class="inspiration-gallery"<?php if (count($groups) > 1) echo ' tabindex="0" role="region" aria-label="' . esc_attr($title) . '"'; ?>>
      <?php foreach ($groups as $group) : ?>
        <div class="inspiration-gallery-group">
          <?php foreach ($group as $index => $card) $render_card($card, $index + 1, true); ?>
        </div>
      <?php endforeach; ?>
    </div>
  <?php elseif ('projects' === $variant && $cards) : ?>
    <div class="inspiration-projects-frame inspiration-framed">
      <div class="inspiration-projects-ornament" aria-hidden="true"></div>
      <div class="inspiration-projects-grid">
        <?php foreach ($cards as $index => $card) $render_card($card, $index + 1, false); ?>
      </div>
    </div>
  <?php elseif ('campaign' === $variant) : ?>
    <div class="inspiration-paper inspiration-campaign-story">
      <h3><?php echo esc_html(get_sub_field('subtitle')); ?></h3>
      <p class="inspiration-campaign-tagline"><?php echo esc_html(get_sub_field('tagline')); ?></p>
      <div class="inspiration-copy"><?php echo wp_kses_post(get_sub_field('body', false)); ?></div>
    </div>
    <div class="inspiration-campaign-visuals">
      <figure class="inspiration-party">
        <div class="inspiration-framed">
          <?php echo wp_get_attachment_image((int) get_sub_field('picture'), 'large', false, ['loading' => 'lazy']); ?>
        </div>
        <figcaption class="inspiration-paper"><?php echo esc_html(get_sub_field('picture_label')); ?></figcaption>
      </figure>
      <figure class="inspiration-campaign-portrait">
        <?php
        $campaign_portrait = (int) get_sub_field('campaign_portrait');
        if ($campaign_portrait) {
          echo wp_get_attachment_image($campaign_portrait, 'large', false, ['loading' => 'lazy']);
        } else {
          ?>
          <img
            src="<?php echo esc_url(get_theme_file_uri('/assets/images/inspiration/adventurer-portrait.png')); ?>"
            alt="Dark-haired elf archer in a fur cloak"
            loading="lazy">
          <?php
        }
        ?>
      </figure>
    </div>
  <?php endif; ?>

  <?php if ('recap' === $variant) :
    $figure = (int) get_sub_field('figure');
    $recap_image_path = get_theme_file_path('/assets/images/inspiration/recap-elf.png');
    $recap_image_hash = is_readable($recap_image_path) ? hash_file('sha256', $recap_image_path) : '';
    $is_current_recap_image = $figure
      && $recap_image_hash
      && hash_equals($recap_image_hash, (string) get_post_meta($figure, '_projecttheme_inspiration_recap_elf', true));

    if ($is_current_recap_image) {
      echo wp_get_attachment_image($figure, 'large', false, ['alt' => 'Dark-haired elf archer in a fur cloak', 'loading' => 'lazy', 'class' => 'inspiration-figure']);
    } else {
      ?>
      <img
        class="inspiration-figure"
        src="<?php echo esc_url(get_theme_file_uri('/assets/images/inspiration/recap-elf.png')); ?>"
        alt="Dark-haired elf archer in a fur cloak"
        loading="lazy">
      <?php
    }
  endif; ?>
</section>
