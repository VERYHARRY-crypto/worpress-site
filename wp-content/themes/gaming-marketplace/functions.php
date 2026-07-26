<?php
/** Gaming Marketplace theme setup. */
if (!defined('ABSPATH')) { exit; }

define('GM_THEME_VERSION', '1.0.0');

add_action('after_setup_theme', static function (): void {
    load_theme_textdomain('gaming-marketplace', get_template_directory() . '/languages');
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', ['search-form', 'gallery', 'caption', 'style', 'script']);
    add_theme_support('align-wide');
    add_theme_support('woocommerce');
    register_nav_menus(['primary' => __('Primary navigation', 'gaming-marketplace'), 'footer' => __('Footer navigation', 'gaming-marketplace')]);
});

add_action('wp_enqueue_scripts', static function (): void {
    wp_enqueue_style('gaming-marketplace', get_template_directory_uri() . '/assets/css/site.css', [], GM_THEME_VERSION);
    wp_enqueue_script('gaming-marketplace', get_template_directory_uri() . '/assets/js/site.js', [], GM_THEME_VERSION, true);
});

function gm_account_url(): string {
    if (is_user_logged_in()) {
        return admin_url('profile.php');
    }
    return wp_login_url(home_url('/'));
}

function gm_product_price(int $post_id): string {
    $price = get_post_meta($post_id, '_gm_price', true);
    return $price !== '' ? number_format_i18n((float) $price, 2) . ' €' : __('View offer', 'gaming-marketplace');
}

function gm_fallback_menu(): void {
    echo '<ul class="menu"><li><a href="' . esc_url(home_url('/')) . '">' . esc_html__('Home', 'gaming-marketplace') . '</a></li>';
    echo '<li><a href="' . esc_url(get_post_type_archive_link('gm_product') ?: home_url('/shop/')) . '">' . esc_html__('Shop', 'gaming-marketplace') . '</a></li>';
    echo '<li><a href="' . esc_url(get_post_type_archive_link('gm_news') ?: home_url('/news/')) . '">' . esc_html__('News', 'gaming-marketplace') . '</a></li></ul>';
}
