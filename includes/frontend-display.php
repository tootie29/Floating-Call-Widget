<?php
/**
 * Front-end Display
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

// Helper function to check if widget should be displayed
function fcw_should_display_widget() {
    // Only show on front-end
    if (is_admin()) {
        return false;
    }
    
    $settings = get_option('fcw_settings', array());
    
    // Check if widget is enabled - default to true if not set
    $enable_widget = isset($settings['enable_widget']) ? (bool) $settings['enable_widget'] : true;
    
    if (!$enable_widget) {
        return false;
    }

    // Display scope: entire website or specific content IDs
    $display_scope = isset($settings['display_scope']) ? $settings['display_scope'] : 'entire_website';
    if ($display_scope === 'by_id') {
        if (!is_singular()) {
            return false;
        }

        $display_ids = array();

        if (isset($settings['display_ids'])) {
            if (is_array($settings['display_ids'])) {
                $display_ids = array_filter(array_map('absint', $settings['display_ids']));
            } else {
                $raw_ids = preg_split('/[\s,]+/', (string) $settings['display_ids']);
                $display_ids = array_filter(array_map('absint', $raw_ids));
            }
        }

        $current_id = (int) get_queried_object_id();

        if (empty($display_ids) || $current_id <= 0 || !in_array($current_id, $display_ids, true)) {
            return false;
        }
    }
    
    // Get call items
    $call_items = isset($settings['call_items']) && is_array($settings['call_items']) ? $settings['call_items'] : array();
    
    // Filter out empty items
    $call_items = array_filter($call_items, function($item) {
        return !empty($item['phone_number']);
    });
    
    if (empty($call_items)) {
        return false;
    }
    
    return $call_items;
}

// Enqueue scripts and styles
add_action('wp_enqueue_scripts', 'fcw_enqueue_scripts');
function fcw_enqueue_scripts() {
    $call_items = fcw_should_display_widget();
    
    if (!$call_items) {
        return;
    }
    
    // Prepare items for VueJS
    $items_data = array();
    foreach ($call_items as $item) {
        $phone_number = isset($item['phone_number']) ? $item['phone_number'] : '';
        $type = isset($item['type']) ? $item['type'] : 'phone';
        $text = isset($item['text']) ? $item['text'] : '';
        $icon_color = isset($item['icon_color']) ? $item['icon_color'] : '#25D366';
        
        // Generate call link if not provided
        $call_link = isset($item['call_link']) ? $item['call_link'] : '';
        
        if ($type === 'whatsapp') {
            // Process WhatsApp message
            $whatsapp_message = isset($item['whatsapp_message']) ? $item['whatsapp_message'] : '';
            
            // Convert HTML to plain text
            if (!empty($whatsapp_message)) {
                // Strip HTML tags and decode HTML entities
                $plain_message = wp_strip_all_tags($whatsapp_message);
                // Decode HTML entities (like &amp; to &, &nbsp; to space, etc.)
                $plain_message = html_entity_decode($plain_message, ENT_QUOTES | ENT_HTML5, 'UTF-8');
                // Trim whitespace
                $plain_message = trim($plain_message);
            } else {
                $plain_message = '';
            }
            
            // Generate link if not provided
            if (empty($call_link)) {
                $phone_clean = preg_replace('/[^0-9]/', '', $phone_number);
                $call_link = 'https://wa.me/' . $phone_clean;
            }
            
            // Append message if it has content (even if custom link was provided)
            if (!empty($plain_message)) {
                // Check if link already has query parameters
                $separator = (strpos($call_link, '?') !== false) ? '&' : '?';
                // URL encode the message for WhatsApp
                $encoded_message = rawurlencode($plain_message);
                $call_link .= $separator . 'text=' . $encoded_message;
            }
        } else {
            // Phone call link
            if (empty($call_link)) {
                $call_link = 'tel:' . preg_replace('/[^0-9+]/', '', $phone_number);
            }
        }
        
        $items_data[] = array(
            'type' => $type,
            'phone_number' => $phone_number,
            'text' => $text,
            'call_link' => $call_link,
            'icon_color' => $icon_color
        );
    }
    
    // Get positioning
    $settings = get_option('fcw_settings', array());
    $position = isset($settings['position']) ? $settings['position'] : 'right';
    $custom_bottom = isset($settings['custom_bottom']) ? $settings['custom_bottom'] : '';
    $custom_left = isset($settings['custom_left']) ? $settings['custom_left'] : '';
    $custom_right = isset($settings['custom_right']) ? $settings['custom_right'] : '';
    
    // Enqueue styles
    wp_enqueue_style(
        'fcw-frontend-style',
        FCW_PLUGIN_URL . 'assets/css/frontend.css',
        array(),
        FCW_VERSION
    );
    
    // Enqueue Vue.js from CDN
    wp_enqueue_script(
        'vuejs',
        'https://cdn.jsdelivr.net/npm/vue@2.6.14/dist/vue.min.js',
        array(),
        '2.6.14',
        true
    );
    
    wp_enqueue_script(
        'fcw-frontend-script',
        FCW_PLUGIN_URL . 'assets/js/frontend.js',
        array('vuejs'),
        FCW_VERSION,
        true
    );
    
    // Localize script with data
    wp_localize_script('fcw-frontend-script', 'fcwData', array(
        'items' => $items_data,
        'position' => $position,
        'customBottom' => $custom_bottom,
        'customLeft' => $custom_left,
        'customRight' => $custom_right
    ));
}

// Add widget container to footer - use multiple hooks for reliability
add_action('wp_footer', 'fcw_display_widget', 999);
add_action('wp_body_open', 'fcw_display_widget', 999); // Fallback for themes that don't use wp_footer properly

function fcw_display_widget() {
    // Prevent duplicate output
    static $output_done = false;
    if ($output_done) {
        return;
    }
    
    $call_items = fcw_should_display_widget();
    
    if (!$call_items) {
        return;
    }
    
    // Get settings for positioning
    $settings = get_option('fcw_settings', array());
    $position = isset($settings['position']) ? $settings['position'] : 'right';
    $custom_bottom = isset($settings['custom_bottom']) ? $settings['custom_bottom'] : '';
    $custom_left = isset($settings['custom_left']) ? $settings['custom_left'] : '';
    $custom_right = isset($settings['custom_right']) ? $settings['custom_right'] : '';
    
    // Build inline styles with !important to ensure they override everything
    $container_style = 'position: fixed !important; z-index: 9999 !important; top: auto !important;';
    
    // Set bottom - ALWAYS set bottom to ensure it's at the bottom
    if (!empty($custom_bottom)) {
        $container_style .= ' bottom: ' . esc_attr($custom_bottom) . ' !important;';
    } else {
        $container_style .= ' bottom: 20px !important;';
    }
    
    // Set left or right based on position from settings
    if ($position === 'left') {
        $container_style .= ' left: ' . (!empty($custom_left) ? esc_attr($custom_left) : '20px') . ' !important;';
        $container_style .= ' right: auto !important;';
        $position_class = 'fcw-position-left';
    } else {
        // Default to right if position is 'right' or not set
        $container_style .= ' right: ' . (!empty($custom_right) ? esc_attr($custom_right) : '20px') . ' !important;';
        $container_style .= ' left: auto !important;';
        $position_class = 'fcw-position-right';
    }
    
    // Output widget container with inline styles and class
    echo '<div id="fcw-widget-container" class="' . esc_attr($position_class) . '" style="' . esc_attr($container_style) . '"></div>' . "\n";
    $output_done = true;
}

