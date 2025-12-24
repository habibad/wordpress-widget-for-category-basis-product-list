<?php
/**
 * Settings Class with Color Picker Support
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

class RCS_Settings {
    
    /**
     * Constructor
     */
    public function __construct() {
        add_action('admin_menu', array($this, 'add_settings_page'));
        add_action('admin_init', array($this, 'register_settings'));
        add_action('admin_enqueue_scripts', array($this, 'enqueue_admin_scripts'));
    }
    
    /**
     * Enqueue admin scripts
     */
    public function enqueue_admin_scripts($hook) {
        // Load color picker on widgets page and settings page
        if ('widgets.php' === $hook || 'settings_page_research-category-sidebar' === $hook) {
            wp_enqueue_style('wp-color-picker');
            wp_enqueue_script('wp-color-picker');
            
            // Add inline script to initialize color picker
            wp_add_inline_script('wp-color-picker', '
                jQuery(document).ready(function($) {
                    // Initialize color pickers
                    $(".color-picker").wpColorPicker();
                    
                    // Re-initialize color pickers on widget update
                    $(document).on("widget-updated widget-added", function(e, widget) {
                        widget.find(".color-picker").wpColorPicker();
                    });
                });
            ');
        }
    }
    
    /**
     * Add settings page
     */
    public function add_settings_page() {
        add_options_page(
            __('Research Category Sidebar Settings', 'research-category-sidebar'),
            __('Category Sidebar', 'research-category-sidebar'),
            'manage_options',
            'research-category-sidebar',
            array($this, 'render_settings_page')
        );
    }
    
    /**
     * Register settings
     */
    public function register_settings() {
        register_setting('rcs_settings_group', 'rcs_settings', array($this, 'sanitize_settings'));
        
        add_settings_section(
            'rcs_general_section',
            __('General Settings', 'research-category-sidebar'),
            array($this, 'general_section_callback'),
            'research-category-sidebar'
        );
        
        add_settings_field(
            'show_product_count',
            __('Show Product Count', 'research-category-sidebar'),
            array($this, 'checkbox_field_callback'),
            'research-category-sidebar',
            'rcs_general_section',
            array('field' => 'show_product_count')
        );
        
        add_settings_field(
            'enable_accordion',
            __('Enable Accordion', 'research-category-sidebar'),
            array($this, 'checkbox_field_callback'),
            'research-category-sidebar',
            'rcs_general_section',
            array('field' => 'enable_accordion')
        );
        
        add_settings_field(
            'hide_empty_categories',
            __('Hide Empty Categories', 'research-category-sidebar'),
            array($this, 'checkbox_field_callback'),
            'research-category-sidebar',
            'rcs_general_section',
            array('field' => 'hide_empty_categories')
        );
        
        add_settings_field(
            'show_subcategories',
            __('Show Products from Subcategories', 'research-category-sidebar'),
            array($this, 'checkbox_field_callback'),
            'research-category-sidebar',
            'rcs_general_section',
            array('field' => 'show_subcategories')
        );
        
        add_settings_field(
            'orderby',
            __('Order By', 'research-category-sidebar'),
            array($this, 'orderby_field_callback'),
            'research-category-sidebar',
            'rcs_general_section'
        );
        
        add_settings_field(
            'order',
            __('Order', 'research-category-sidebar'),
            array($this, 'order_field_callback'),
            'research-category-sidebar',
            'rcs_general_section'
        );
        
        add_settings_field(
            'exclude_categories',
            __('Exclude Categories', 'research-category-sidebar'),
            array($this, 'text_field_callback'),
            'research-category-sidebar',
            'rcs_general_section',
            array('field' => 'exclude_categories')
        );
    }
    
    /**
     * General section callback
     */
    public function general_section_callback() {
        echo '<p>' . __('Configure the default settings for the Research Category Sidebar widget.', 'research-category-sidebar') . '</p>';
    }
    
    /**
     * Checkbox field callback
     */
    public function checkbox_field_callback($args) {
        $options = get_option('rcs_settings');
        $field = $args['field'];
        $checked = isset($options[$field]) ? $options[$field] : false;
        ?>
        <input type="checkbox" name="rcs_settings[<?php echo esc_attr($field); ?>]" value="1" <?php checked($checked, 1); ?>>
        <?php
    }
    
    /**
     * Text field callback
     */
    public function text_field_callback($args) {
        $options = get_option('rcs_settings');
        $field = $args['field'];
        $value = isset($options[$field]) ? $options[$field] : '';
        ?>
        <input type="text" name="rcs_settings[<?php echo esc_attr($field); ?>]" value="<?php echo esc_attr($value); ?>" class="regular-text">
        <p class="description"><?php _e('Enter comma-separated category IDs to exclude. Find IDs in Products > Categories.', 'research-category-sidebar'); ?></p>
        <?php
    }
    
    /**
     * Order by field callback
     */
    public function orderby_field_callback() {
        $options = get_option('rcs_settings');
        $value = isset($options['orderby']) ? $options['orderby'] : 'name';
        ?>
        <select name="rcs_settings[orderby]">
            <option value="name" <?php selected($value, 'name'); ?>><?php _e('Name', 'research-category-sidebar'); ?></option>
            <option value="title" <?php selected($value, 'title'); ?>><?php _e('Title', 'research-category-sidebar'); ?></option>
            <option value="date" <?php selected($value, 'date'); ?>><?php _e('Date', 'research-category-sidebar'); ?></option>
            <option value="menu_order" <?php selected($value, 'menu_order'); ?>><?php _e('Menu Order', 'research-category-sidebar'); ?></option>
        </select>
        <?php
    }
    
    /**
     * Order field callback
     */
    public function order_field_callback() {
        $options = get_option('rcs_settings');
        $value = isset($options['order']) ? $options['order'] : 'ASC';
        ?>
        <select name="rcs_settings[order]">
            <option value="ASC" <?php selected($value, 'ASC'); ?>><?php _e('Ascending', 'research-category-sidebar'); ?></option>
            <option value="DESC" <?php selected($value, 'DESC'); ?>><?php _e('Descending', 'research-category-sidebar'); ?></option>
        </select>
        <?php
    }
    
    /**
     * Sanitize settings
     */
    public function sanitize_settings($input) {
        $sanitized = array();
        
        $sanitized['show_product_count'] = !empty($input['show_product_count']) ? 1 : 0;
        $sanitized['enable_accordion'] = !empty($input['enable_accordion']) ? 1 : 0;
        $sanitized['hide_empty_categories'] = !empty($input['hide_empty_categories']) ? 1 : 0;
        $sanitized['show_subcategories'] = !empty($input['show_subcategories']) ? 1 : 0;
        $sanitized['orderby'] = sanitize_text_field($input['orderby']);
        $sanitized['order'] = sanitize_text_field($input['order']);
        $sanitized['exclude_categories'] = sanitize_text_field($input['exclude_categories']);
        
        return $sanitized;
    }
    
    /**
     * Render settings page
     */
    public function render_settings_page() {
        if (!current_user_can('manage_options')) {
            return;
        }
        ?>
        <div class="wrap">
            <h1><?php echo esc_html(get_admin_page_title()); ?></h1>
            
            <div class="rcs-settings-info" style="background: #fff; padding: 20px; margin: 20px 0; border-left: 4px solid #2271b1;">
                <h2><?php _e('How to Use', 'research-category-sidebar'); ?></h2>
                
                <h3><?php _e('Widget Usage', 'research-category-sidebar'); ?></h3>
                <ol>
                    <li><?php _e('Go to <strong>Appearance > Widgets</strong>', 'research-category-sidebar'); ?></li>
                    <li><?php _e('Find the "Research Category Sidebar" widget', 'research-category-sidebar'); ?></li>
                    <li><?php _e('Drag it to your desired sidebar area', 'research-category-sidebar'); ?></li>
                    <li><?php _e('Configure the settings including colors, fonts, and display options', 'research-category-sidebar'); ?></li>
                    <li><?php _e('Save the widget', 'research-category-sidebar'); ?></li>
                </ol>
                
                <h3><?php _e('Shortcode Usage', 'research-category-sidebar'); ?></h3>
                <p><strong><?php _e('Basic shortcode:', 'research-category-sidebar'); ?></strong></p>
                <code>[research_categories]</code>
                
                <p><strong><?php _e('Shortcode with parameters:', 'research-category-sidebar'); ?></strong></p>
                <code>[research_categories show_count="true" enable_accordion="true" orderby="name" order="ASC"]</code>
                
                <h3><?php _e('Template Usage', 'research-category-sidebar'); ?></h3>
                <p><?php _e('Add this code to your theme files:', 'research-category-sidebar'); ?></p>
                <code>&lt;?php echo do_shortcode('[research_categories]'); ?&gt;</code>
                
                <h3><?php _e('Styling Features', 'research-category-sidebar'); ?></h3>
                <ul>
                    <li>✓ <?php _e('Customizable heading font size and color', 'research-category-sidebar'); ?></li>
                    <li>✓ <?php _e('Customizable product link font size and color', 'research-category-sidebar'); ?></li>
                    <li>✓ <?php _e('Customizable hover colors', 'research-category-sidebar'); ?></li>
                    <li>✓ <?php _e('Customizable background and border colors', 'research-category-sidebar'); ?></li>
                    <li>✓ <?php _e('All product names are clickable and link to product pages', 'research-category-sidebar'); ?></li>
                    <li>✓ <?php _e('Optional accordion functionality', 'research-category-sidebar'); ?></li>
                    <li>✓ <?php _e('Responsive design', 'research-category-sidebar'); ?></li>
                </ul>
            </div>
            
            <form action="options.php" method="post">
                <?php
                settings_fields('rcs_settings_group');
                do_settings_sections('research-category-sidebar');
                submit_button(__('Save Settings', 'research-category-sidebar'));
                ?>
            </form>
        </div>
        
        <style>
            .rcs-settings-info h3 {
                margin-top: 20px;
                color: #2271b1;
            }
            .rcs-settings-info code {
                background: #f5f5f5;
                padding: 10px;
                display: block;
                margin: 10px 0;
                border-radius: 3px;
                font-family: monospace;
            }
            .rcs-settings-info ul {
                list-style: none;
                padding-left: 0;
            }
            .rcs-settings-info ul li {
                padding: 5px 0;
            }
        </style>
        <?php
    }
}
