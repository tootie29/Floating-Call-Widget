<?php
/**
 * Admin Settings Page
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

// Add admin menu
add_action('admin_menu', 'fcw_add_admin_menu');
function fcw_add_admin_menu() {
    add_options_page(
        __('Floating Call Widget Settings', 'floating-call-widget'),
        __('Floating Call Widget', 'floating-call-widget'),
        'manage_options',
        'floating-call-widget',
        'fcw_settings_page'
    );
}

// Register settings
add_action('admin_init', 'fcw_register_settings');
function fcw_register_settings() {
    register_setting('fcw_settings_group', 'fcw_settings', 'fcw_sanitize_settings');
}

// Sanitize settings
function fcw_sanitize_settings($input) {
    $sanitized = array();
    
    // Enable widget
    $sanitized['enable_widget'] = isset($input['enable_widget']) ? (bool) $input['enable_widget'] : false;
    
    // Position
    $sanitized['position'] = isset($input['position']) && in_array($input['position'], array('left', 'right')) 
        ? sanitize_text_field($input['position']) 
        : 'right';

    // Display scope
    $sanitized['display_scope'] = isset($input['display_scope']) && in_array($input['display_scope'], array('entire_website', 'by_id'), true)
        ? sanitize_text_field($input['display_scope'])
        : 'entire_website';

    // Display IDs (comma/space/new line separated)
    $sanitized['display_ids'] = array();
    if (isset($input['display_ids'])) {
        $raw_ids = is_array($input['display_ids']) ? implode(',', $input['display_ids']) : $input['display_ids'];
        $parsed_ids = preg_split('/[\s,]+/', (string) $raw_ids);
        $parsed_ids = array_filter(array_map('absint', $parsed_ids));
        $sanitized['display_ids'] = array_values(array_unique($parsed_ids));
    }
    
    // Custom positioning
    $sanitized['custom_bottom'] = isset($input['custom_bottom']) ? sanitize_text_field($input['custom_bottom']) : '';
    $sanitized['custom_left'] = isset($input['custom_left']) ? sanitize_text_field($input['custom_left']) : '';
    $sanitized['custom_right'] = isset($input['custom_right']) ? sanitize_text_field($input['custom_right']) : '';
    
    // Call items
    $sanitized['call_items'] = array();
    if (isset($input['call_items']) && is_array($input['call_items'])) {
        foreach ($input['call_items'] as $item) {
            $sanitized_item = array();
            $sanitized_item['type'] = isset($item['type']) && in_array($item['type'], array('phone', 'whatsapp')) 
                ? sanitize_text_field($item['type']) 
                : 'phone';
            $sanitized_item['phone_number'] = isset($item['phone_number']) ? sanitize_text_field($item['phone_number']) : '';
            $sanitized_item['text'] = isset($item['text']) ? sanitize_text_field($item['text']) : '';
            $sanitized_item['call_link'] = isset($item['call_link']) ? esc_url_raw($item['call_link']) : '';
            $sanitized_item['whatsapp_message'] = isset($item['whatsapp_message']) ? wp_kses_post($item['whatsapp_message']) : '';
            $sanitized_item['icon_color'] = isset($item['icon_color']) ? sanitize_hex_color($item['icon_color']) : '#25D366';
            
            if (!empty($sanitized_item['phone_number'])) {
                $sanitized['call_items'][] = $sanitized_item;
            }
        }
    }
    
    return $sanitized;
}

// Settings page HTML
function fcw_settings_page() {
    if (!current_user_can('manage_options')) {
        return;
    }
    
    $settings = get_option('fcw_settings', array());
    $enable_widget = isset($settings['enable_widget']) ? $settings['enable_widget'] : true;
    $position = isset($settings['position']) ? $settings['position'] : 'right';
    $display_scope = isset($settings['display_scope']) ? $settings['display_scope'] : 'entire_website';
    $display_ids = isset($settings['display_ids']) && is_array($settings['display_ids']) ? $settings['display_ids'] : array();
    $display_ids_value = implode(', ', $display_ids);
    $custom_bottom = isset($settings['custom_bottom']) ? $settings['custom_bottom'] : '';
    $custom_left = isset($settings['custom_left']) ? $settings['custom_left'] : '';
    $custom_right = isset($settings['custom_right']) ? $settings['custom_right'] : '';
    $call_items = isset($settings['call_items']) ? $settings['call_items'] : array();
    
    ?>
    <div class="wrap">
        <h1><?php echo esc_html(get_admin_page_title()); ?></h1>
        
        <form action="options.php" method="post" id="fcw-settings-form">
            <?php settings_fields('fcw_settings_group'); ?>
            
            <table class="form-table">
                <tr>
                    <th scope="row">
                        <label for="fcw_enable_widget"><?php _e('Enable Widget', 'floating-call-widget'); ?></label>
                    </th>
                    <td>
                        <label>
                            <input type="checkbox" id="fcw_enable_widget" name="fcw_settings[enable_widget]" value="1" <?php checked($enable_widget, true); ?>>
                            <?php _e('Display floating call widget on front-end', 'floating-call-widget'); ?>
                        </label>
                    </td>
                </tr>
                
                <tr>
                    <th scope="row">
                        <label for="fcw_position"><?php _e('Widget Position', 'floating-call-widget'); ?></label>
                    </th>
                    <td>
                        <select id="fcw_position" name="fcw_settings[position]">
                            <option value="right" <?php selected($position, 'right'); ?>><?php _e('Bottom Right', 'floating-call-widget'); ?></option>
                            <option value="left" <?php selected($position, 'left'); ?>><?php _e('Bottom Left', 'floating-call-widget'); ?></option>
                        </select>
                    </td>
                </tr>

                <tr>
                    <th scope="row">
                        <label for="fcw_display_scope"><?php _e('Display Location', 'floating-call-widget'); ?></label>
                    </th>
                    <td>
                        <select id="fcw_display_scope" name="fcw_settings[display_scope]">
                            <option value="entire_website" <?php selected($display_scope, 'entire_website'); ?>><?php _e('Entire website', 'floating-call-widget'); ?></option>
                            <option value="by_id" <?php selected($display_scope, 'by_id'); ?>><?php _e('By ID', 'floating-call-widget'); ?></option>
                        </select>
                        <p class="description"><?php _e('Choose where the floating button should be displayed.', 'floating-call-widget'); ?></p>
                    </td>
                </tr>

                <tr>
                    <th scope="row">
                        <label for="fcw_display_ids"><?php _e('Post/Page/CPT IDs', 'floating-call-widget'); ?></label>
                    </th>
                    <td>
                        <input
                            type="text"
                            id="fcw_display_ids"
                            name="fcw_settings[display_ids]"
                            value="<?php echo esc_attr($display_ids_value); ?>"
                            class="regular-text"
                            placeholder="<?php esc_attr_e('e.g., 12, 45, 78', 'floating-call-widget'); ?>"
                        >
                        <p class="description"><?php _e('Used only when "By ID" is selected. Enter one or more IDs separated by commas, spaces, or new lines.', 'floating-call-widget'); ?></p>
                    </td>
                </tr>
                
                <tr>
                    <th scope="row">
                        <label><?php _e('Custom Positioning', 'floating-call-widget'); ?></label>
                    </th>
                    <td>
                        <p class="description"><?php _e('Leave empty to use default positioning. Use CSS units (px, %, em, etc.)', 'floating-call-widget'); ?></p>
                        <label>
                            <?php _e('Bottom:', 'floating-call-widget'); ?>
                            <input type="text" name="fcw_settings[custom_bottom]" value="<?php echo esc_attr($custom_bottom); ?>" placeholder="e.g., 20px" style="width: 150px;">
                        </label>
                        <br><br>
                        <label>
                            <?php _e('Left:', 'floating-call-widget'); ?>
                            <input type="text" name="fcw_settings[custom_left]" value="<?php echo esc_attr($custom_left); ?>" placeholder="e.g., 20px" style="width: 150px;">
                        </label>
                        <br><br>
                        <label>
                            <?php _e('Right:', 'floating-call-widget'); ?>
                            <input type="text" name="fcw_settings[custom_right]" value="<?php echo esc_attr($custom_right); ?>" placeholder="e.g., 20px" style="width: 150px;">
                        </label>
                    </td>
                </tr>
            </table>
            
            <h2><?php _e('Call Items', 'floating-call-widget'); ?></h2>
            <div id="fcw-call-items-container">
                <?php if (!empty($call_items)): ?>
                    <?php foreach ($call_items as $index => $item): ?>
                        <div class="fcw-call-item" data-index="<?php echo esc_attr($index); ?>">
                            <div class="fcw-item-header">
                                <h3><?php _e('Item', 'floating-call-widget'); ?> #<?php echo esc_html($index + 1); ?></h3>
                                <button type="button" class="button fcw-remove-item"><?php _e('Remove', 'floating-call-widget'); ?></button>
                            </div>
                            <table class="form-table">
                                <tr>
                                    <th scope="row">
                                        <label><?php _e('Type', 'floating-call-widget'); ?></label>
                                    </th>
                                    <td>
                                        <select name="fcw_settings[call_items][<?php echo esc_attr($index); ?>][type]" class="fcw-item-type">
                                            <option value="phone" <?php selected($item['type'], 'phone'); ?>><?php _e('Phone', 'floating-call-widget'); ?></option>
                                            <option value="whatsapp" <?php selected($item['type'], 'whatsapp'); ?>><?php _e('WhatsApp', 'floating-call-widget'); ?></option>
                                        </select>
                                    </td>
                                </tr>
                                <tr>
                                    <th scope="row">
                                        <label><?php _e('Phone/WhatsApp Number', 'floating-call-widget'); ?></label>
                                    </th>
                                    <td>
                                        <input type="text" name="fcw_settings[call_items][<?php echo esc_attr($index); ?>][phone_number]" value="<?php echo esc_attr($item['phone_number']); ?>" class="regular-text" required>
                                    </td>
                                </tr>
                                <tr>
                                    <th scope="row">
                                        <label><?php _e('Display Text', 'floating-call-widget'); ?></label>
                                    </th>
                                    <td>
                                        <input type="text" name="fcw_settings[call_items][<?php echo esc_attr($index); ?>][text]" value="<?php echo esc_attr($item['text']); ?>" class="regular-text">
                                    </td>
                                </tr>
                                <tr>
                                    <th scope="row">
                                        <label><?php _e('Call Link', 'floating-call-widget'); ?></label>
                                    </th>
                                    <td>
                                        <input type="url" name="fcw_settings[call_items][<?php echo esc_attr($index); ?>][call_link]" value="<?php echo esc_url($item['call_link']); ?>" class="regular-text">
                                        <p class="description"><?php _e('Leave empty to auto-generate (tel: or whatsapp://)', 'floating-call-widget'); ?></p>
                                    </td>
                                </tr>
                                <tr class="fcw-whatsapp-message-row" style="<?php echo $item['type'] === 'whatsapp' ? '' : 'display:none;'; ?>">
                                    <th scope="row">
                                        <label><?php _e('WhatsApp Message', 'floating-call-widget'); ?></label>
                                    </th>
                                    <td>
                                        <?php
                                        $editor_id = 'fcw_whatsapp_message_' . $index;
                                        $content = isset($item['whatsapp_message']) ? $item['whatsapp_message'] : '';
                                        wp_editor($content, $editor_id, array(
                                            'textarea_name' => 'fcw_settings[call_items][' . $index . '][whatsapp_message]',
                                            'textarea_rows' => 5,
                                            'media_buttons' => false,
                                            'teeny' => true
                                        ));
                                        ?>
                                    </td>
                                </tr>
                                <tr>
                                    <th scope="row">
                                        <label><?php _e('Icon Color', 'floating-call-widget'); ?></label>
                                    </th>
                                    <td>
                                        <input type="text" name="fcw_settings[call_items][<?php echo esc_attr($index); ?>][icon_color]" value="<?php echo esc_attr($item['icon_color']); ?>" class="fcw-color-picker" data-default-color="#25D366">
                                    </td>
                                </tr>
                            </table>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
            
            <button type="button" id="fcw-add-item" class="button button-primary"><?php _e('Add New Item', 'floating-call-widget'); ?></button>
            
            <?php submit_button(); ?>
        </form>
    </div>
    
    <script type="text/html" id="fcw-item-template">
        <div class="fcw-call-item" data-index="{{INDEX}}">
            <div class="fcw-item-header">
                <h3><?php _e('Item', 'floating-call-widget'); ?> #{{INDEX_PLUS}}</h3>
                <button type="button" class="button fcw-remove-item"><?php _e('Remove', 'floating-call-widget'); ?></button>
            </div>
            <table class="form-table">
                <tr>
                    <th scope="row">
                        <label><?php _e('Type', 'floating-call-widget'); ?></label>
                    </th>
                    <td>
                        <select name="fcw_settings[call_items][{{INDEX}}][type]" class="fcw-item-type">
                            <option value="phone"><?php _e('Phone', 'floating-call-widget'); ?></option>
                            <option value="whatsapp"><?php _e('WhatsApp', 'floating-call-widget'); ?></option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <th scope="row">
                        <label><?php _e('Phone/WhatsApp Number', 'floating-call-widget'); ?></label>
                    </th>
                    <td>
                        <input type="text" name="fcw_settings[call_items][{{INDEX}}][phone_number]" class="regular-text" required>
                    </td>
                </tr>
                <tr>
                    <th scope="row">
                        <label><?php _e('Display Text', 'floating-call-widget'); ?></label>
                    </th>
                    <td>
                        <input type="text" name="fcw_settings[call_items][{{INDEX}}][text]" class="regular-text">
                    </td>
                </tr>
                <tr>
                    <th scope="row">
                        <label><?php _e('Call Link', 'floating-call-widget'); ?></label>
                    </th>
                    <td>
                        <input type="url" name="fcw_settings[call_items][{{INDEX}}][call_link]" class="regular-text">
                        <p class="description"><?php _e('Leave empty to auto-generate (tel: or whatsapp://)', 'floating-call-widget'); ?></p>
                    </td>
                </tr>
                <tr class="fcw-whatsapp-message-row" style="display:none;">
                    <th scope="row">
                        <label><?php _e('WhatsApp Message', 'floating-call-widget'); ?></label>
                    </th>
                    <td>
                        <div class="fcw-wysiwyg-placeholder" data-index="{{INDEX}}"></div>
                    </td>
                </tr>
                <tr>
                    <th scope="row">
                        <label><?php _e('Icon Color', 'floating-call-widget'); ?></label>
                    </th>
                    <td>
                        <input type="text" name="fcw_settings[call_items][{{INDEX}}][icon_color]" class="fcw-color-picker" data-default-color="#25D366">
                    </td>
                </tr>
            </table>
        </div>
    </script>
    
    <?php
}

// Enqueue admin scripts and styles
add_action('admin_enqueue_scripts', 'fcw_admin_enqueue_scripts');
function fcw_admin_enqueue_scripts($hook) {
    if ($hook !== 'settings_page_floating-call-widget') {
        return;
    }
    
    wp_enqueue_style('wp-color-picker');
    wp_enqueue_script('wp-color-picker');
    wp_enqueue_script('jquery');
    
    // Enqueue editor scripts for WYSIWYG
    wp_enqueue_editor();
    wp_enqueue_script('quicktags');
    
    wp_enqueue_style(
        'fcw-admin-style',
        FCW_PLUGIN_URL . 'assets/css/admin.css',
        array(),
        FCW_VERSION
    );
    
    wp_enqueue_script(
        'fcw-admin-script',
        FCW_PLUGIN_URL . 'assets/js/admin.js',
        array('jquery', 'wp-color-picker', 'quicktags'),
        FCW_VERSION,
        true
    );
}

