<?php
/**
 * Plugin Name: Research Category Sidebar
 * Plugin URI: https://nationalsciencelabs.com
 * Description: Display product categories with their products in a customizable sidebar widget with full styling controls
 * Version: 1.0.1
 * Author: Md Anikur Rahman
 * Author URI: https://nationalsciencelabs.com
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: research-category-sidebar
 * Domain Path: /languages
 * Requires at least: 5.0
 * Requires PHP: 7.2
 * WC requires at least: 3.0
 * WC tested up to: 9.0
 * Requires Plugins: woocommerce
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

// Declare HPOS compatibility
add_action('before_woocommerce_init', function() {
    if (class_exists(\Automattic\WooCommerce\Utilities\FeaturesUtil::class)) {
        \Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility('custom_order_tables', __FILE__, true);
    }
});

// Define plugin constants
define('RCS_VERSION', '1.0.1');
define('RCS_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('RCS_PLUGIN_URL', plugin_dir_url(__FILE__));
define('RCS_PLUGIN_BASENAME', plugin_basename(__FILE__));

/**
 * Main Plugin Class
 */
class Research_Category_Sidebar {
    
    /**
     * Instance of this class
     */
    private static $instance = null;
    
    /**
     * Get instance
     */
    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    /**
     * Constructor
     */
    private function __construct() {
        $this->init();
    }
    
    /**
     * Initialize plugin
     */
    private function init() {
        // Load plugin textdomain
        add_action('plugins_loaded', array($this, 'load_textdomain'));
        
        // Include required files
        $this->include_files();
        
        // Initialize components
        add_action('widgets_init', array($this, 'register_widget'));
        add_action('wp_enqueue_scripts', array($this, 'enqueue_assets'));
        
        // Admin settings
        if (is_admin()) {
            new RCS_Settings();
        }
        
        // Register shortcode
        new RCS_Shortcode();
        
        // Activation/Deactivation hooks
        register_activation_hook(__FILE__, array($this, 'activate'));
        register_deactivation_hook(__FILE__, array($this, 'deactivate'));
    }
    
    /**
     * Include required files
     */
    private function include_files() {
        require_once RCS_PLUGIN_DIR . 'includes/class-widget.php';
        require_once RCS_PLUGIN_DIR . 'includes/class-settings.php';
        require_once RCS_PLUGIN_DIR . 'includes/class-shortcode.php';
    }
    
    /**
     * Load plugin textdomain
     */
    public function load_textdomain() {
        load_plugin_textdomain(
            'research-category-sidebar',
            false,
            dirname(RCS_PLUGIN_BASENAME) . '/languages'
        );
    }
    
    /**
     * Register widget
     */
    public function register_widget() {
        register_widget('RCS_Widget');
    }
    
    /**
     * Enqueue assets
     */
    public function enqueue_assets() {
        // CSS is now inline with !important to prevent conflicts
        // External CSS file disabled to ensure widget controls work properly
        /*
        wp_enqueue_style(
            'rcs-style',
            RCS_PLUGIN_URL . 'assets/css/style.css',
            array(),
            RCS_VERSION
        );
        */
        
        // Get options
        $options = get_option('rcs_settings', array());
        $enable_accordion = isset($options['enable_accordion']) ? $options['enable_accordion'] : false;
        
        // Enqueue JS if accordion is enabled
        if ($enable_accordion) {
            wp_enqueue_script(
                'rcs-accordion',
                RCS_PLUGIN_URL . 'assets/js/accordion.js',
                array('jquery'),
                RCS_VERSION,
                true
            );
        }
    }
    
    /**
     * Plugin activation
     */
    public function activate() {
        // Set default options
        $default_options = array(
            'show_product_count' => true,
            'enable_accordion' => false,
            'hide_empty_categories' => true,
            'orderby' => 'name',
            'order' => 'ASC',
            'exclude_categories' => '',
            'show_subcategories' => false,
        );
        
        add_option('rcs_settings', $default_options);
        
        // Flush rewrite rules
        flush_rewrite_rules();
    }
    
    /**
     * Plugin deactivation
     */
    public function deactivate() {
        // Flush rewrite rules
        flush_rewrite_rules();
    }
}

/**
 * Initialize the plugin
 */
function rcs_init() {
    return Research_Category_Sidebar::get_instance();
}

// Start the plugin
rcs_init();
