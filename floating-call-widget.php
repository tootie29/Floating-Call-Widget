<?php
/**
 * Plugin Name: Floating Call Widget
 * Plugin URI: https://example.com/floating-call-widget
 * Description: A floating call widget that displays phone and WhatsApp contact buttons with customizable colors and positioning.
 * Version: 1.0.0
 * Author: Your Name
 * Author URI: https://example.com
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: floating-call-widget
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

// Define plugin constants
define('FCW_VERSION', '1.0.0');
define('FCW_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('FCW_PLUGIN_URL', plugin_dir_url(__FILE__));

// Include admin settings
require_once FCW_PLUGIN_DIR . 'includes/admin-settings.php';

// Include front-end display
require_once FCW_PLUGIN_DIR . 'includes/frontend-display.php';

// Activation hook
register_activation_hook(__FILE__, 'fcw_activate');
function fcw_activate() {
    // Set default options
    $default_options = array(
        'enable_widget' => true,
        'position' => 'right',
        'display_scope' => 'entire_website',
        'display_ids' => array(),
        'custom_bottom' => '',
        'custom_left' => '',
        'custom_right' => '',
        'call_items' => array()
    );
    
    if (!get_option('fcw_settings')) {
        add_option('fcw_settings', $default_options);
    }
}

// Deactivation hook
register_deactivation_hook(__FILE__, 'fcw_deactivate');
function fcw_deactivate() {
    // Clean up if needed
}

