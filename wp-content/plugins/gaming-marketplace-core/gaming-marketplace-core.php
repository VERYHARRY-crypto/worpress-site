<?php
/**
 * Plugin Name: Gaming Marketplace Core
 * Description: WordPress-native products, news, support, settings and secure REST access for the Gaming Marketplace theme.
 * Version: 1.0.0
 * Requires at least: 6.4
 * Requires PHP: 8.1
 * Author: Marketplace Team
 * License: GPL-2.0-or-later
 * Text Domain: gaming-marketplace-core
 */
if (!defined('ABSPATH')) { exit; }

define('GM_CORE_VERSION', '1.0.0');
define('GM_CORE_FILE', __FILE__);
define('GM_CORE_PATH', plugin_dir_path(__FILE__));

require_once GM_CORE_PATH . 'includes/class-gm-content.php';
require_once GM_CORE_PATH . 'includes/class-gm-admin.php';
require_once GM_CORE_PATH . 'includes/class-gm-rest.php';

add_action('plugins_loaded', static function (): void {
    GM_Content::init();
    GM_Admin::init();
    GM_REST::init();
});
register_activation_hook(__FILE__, ['GM_Content', 'activate']);
register_deactivation_hook(__FILE__, 'flush_rewrite_rules');
