<?php

// MENUS
function _custom_theme_register_menu() {
    register_nav_menus(
        array(
            'menu-main' => __( 'Menu principal' ),
            'menu-footer' => __( 'Menu footer' ),
        )
    );
}
add_action( 'init', '_custom_theme_register_menu' );

function custom_setup() {
    // Images
    add_theme_support( 'post-thumbnails' );

    // Title tags
    add_theme_support('title-tag');

    // Languages
    load_theme_textdomain('textdomaintomodify', get_template_directory() . '/languages');

    // HTML 5 - Example : deletes type="*" in scripts and style tags
    add_theme_support( 'html5', [ 'script', 'style' ] );

    // Remove SVG and global styles
    remove_action('wp_enqueue_scripts', 'wp_enqueue_global_styles');
    remove_action('wp_body_open', 'wp_global_styles_render_svg_filters' );

    // Remove wp_footer actions which add's global inline styles
    remove_action('wp_footer', 'wp_enqueue_global_styles', 1);

    // Remove render_block filters which adds unnecessary stuff
    remove_filter('render_block', 'wp_render_duotone_support');
    remove_filter('render_block', 'wp_restore_group_inner_container');
    remove_filter('render_block', 'wp_render_layout_support_flag');

    // Remove useless WP image sizes
    remove_image_size( '1536x1536' );
    remove_image_size( '2048x2048' );

    // Custom image sizes
    add_image_size( 'extra-large', 1920, 1920, false );
}
add_action('after_setup_theme', 'custom_setup');

/**
 * Set the theme's recommended WordPress media sizes once.
 */
function projecttheme_configure_media_sizes() {
    if ( get_option( 'projecttheme_media_sizes_version' ) === '1' ) {
        return;
    }

    update_option( 'thumbnail_size_w', 150 );
    update_option( 'thumbnail_size_h', 150 );
    update_option( 'thumbnail_crop', 1 );
    update_option( 'medium_size_w', 500 );
    update_option( 'medium_size_h', 500 );
    update_option( 'large_size_w', 1000 );
    update_option( 'large_size_h', 1000 );
    update_option( 'projecttheme_media_sizes_version', '1' );
}
add_action( 'after_switch_theme', 'projecttheme_configure_media_sizes' );

function projecttheme_image_size_names( $sizes ) {
    $sizes['extra-large'] = __( 'Extra groß (max. 1920 × 1920)', 'textdomaintomodify' );

    return $sizes;
}
add_filter( 'image_size_names_choose', 'projecttheme_image_size_names' );

// Giving credits
function remove_footer_admin () {
    echo 'Theme Autorin: <a href="https://www.tanja-kobler.com" target="_blank">Tanja Kobler</a>';
}
add_filter('admin_footer_text', 'remove_footer_admin');

// Move Yoast to bottom
function yoasttobottom() {
    return 'low';
}
add_filter( 'wpseo_metabox_prio', 'yoasttobottom');

// Remove WP Emoji
remove_action('wp_head', 'print_emoji_detection_script', 7);
remove_action('wp_print_styles', 'print_emoji_styles');
remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
remove_action( 'admin_print_styles', 'print_emoji_styles' );
remove_action('wp_head', 'wp_generator');

// delete wp-embed.js from footer
function my_deregister_scripts() {
    wp_deregister_script( 'wp-embed' );
}
add_action( 'wp_footer', 'my_deregister_scripts' );


// add SVG to allowed file uploads
function add_file_types_to_uploads($mime_types) {
    $mime_types['svg'] = 'image/svg+xml';

    return $mime_types;
}
add_action('upload_mimes', 'add_file_types_to_uploads', 1, 1);

//disable update emails
add_filter( 'auto_plugin_update_send_email', '__return_false' );
add_filter( 'auto_theme_update_send_email', '__return_false' );

// disable Gutenberg for all post types
add_filter( 'use_block_editor_for_post_type', '__return_false' );
/** Use the project's name for the DnD pages. */
add_filter('document_title_parts', static function ($parts) {
    if (is_page('startseite')) {
        $parts['title'] = __('Unlock the world of DnD', 'textdomaintomodify');
        unset($parts['tagline']);
        return $parts;
    }
    if (is_page(['about-us', 'know-how', 'equipment', 'inspiration'])) {
        $parts['site'] = 'DnD';
    }
    return $parts;
});

add_action('wp_head', static function () {
    if (!is_page(['about-us', 'know-how', 'startseite', 'equipment', 'inspiration']) || defined('WPSEO_VERSION') || defined('RANK_MATH_VERSION')) {
        return;
    }

    $page_id = get_queried_object_id();
    $layout = [
        'know-how' => 'know_how_section',
        'startseite' => 'starting_page_desktop',
        'about-us' => 'homepage_desktop',
        'equipment' => 'equipment_section',
        'inspiration' => 'inspiration_section',
    ][get_post_field('post_name', $page_id)];
    $modules = (array) get_post_meta($page_id, 'page_modules', true);
    $index = array_search($layout, $modules, true);
    if (in_array($layout, ['equipment_section', 'inspiration_section'], true)) {
        foreach ($modules as $row => $module) {
            if ($layout === $module && 'intro' === get_post_meta($page_id, 'page_modules_' . $row . '_variant', true)) {
                $index = $row;
                break;
            }
        }
    }
    $text = false !== $index ? get_post_meta($page_id, 'page_modules_' . $index . '_text', true) : '';
    if (false !== $index && 'starting_page_desktop' === $layout) {
        $text = get_post_meta($page_id, 'page_modules_' . $index . '_title', true) . ' ' . $text;
    }
    if (!$text && 'know_how_section' === $layout) {
        $text = get_post_meta($page_id, 'know_how_intro_text', true);
    }
    $description = wp_html_excerpt(trim(preg_replace('/\s+/', ' ', wp_strip_all_tags($text))), 155, '…');
    if ($description) {
        printf("<meta name=\"description\" content=\"%s\">\n", esc_attr($description));
    }
});
