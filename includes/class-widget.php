<?php
/**
 * Widget Class with Enhanced Styling Controls
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

class RCS_Widget extends WP_Widget {
    
    /**
     * Flag to track if count should be shown
     */
    private $show_count_flag = true;
    
    /**
     * Constructor
     */
    public function __construct() {
        parent::__construct(
            'rcs_widget',
            __('Research Category Sidebar', 'research-category-sidebar'),
            array(
                'description' => __('Display product categories with their products', 'research-category-sidebar'),
                'classname' => 'research-category-sidebar-widget',
            )
        );
    }
    
    /**
     * Front-end display of widget
     */
    public function widget($args, $instance) {
        // Get widget instance settings with proper boolean handling
        $title = !empty($instance['title']) ? $instance['title'] : '';
        
        // Use array_key_exists to properly detect unchecked checkboxes
        $show_count = array_key_exists('show_count', $instance) ? (bool)$instance['show_count'] : true;
        $enable_accordion = array_key_exists('enable_accordion', $instance) ? (bool)$instance['enable_accordion'] : false;
        $hide_empty = array_key_exists('hide_empty', $instance) ? (bool)$instance['hide_empty'] : true;
        $show_subcats = array_key_exists('show_subcategories', $instance) ? (bool)$instance['show_subcategories'] : false;
        
        $orderby = !empty($instance['orderby']) ? $instance['orderby'] : 'name';
        $order = !empty($instance['order']) ? $instance['order'] : 'ASC';
        $exclude_cats = !empty($instance['exclude_categories']) ? $instance['exclude_categories'] : '';
        
        // Styling options with proper defaults
        $heading_font_size = isset($instance['heading_font_size']) && $instance['heading_font_size'] !== '' ? $instance['heading_font_size'] : '18';
        $heading_color = !empty($instance['heading_color']) ? $instance['heading_color'] : '#2271b1';
        $product_font_size = isset($instance['product_font_size']) && $instance['product_font_size'] !== '' ? $instance['product_font_size'] : '14';
        $product_color = !empty($instance['product_color']) ? $instance['product_color'] : '#333333';
        $product_hover_color = !empty($instance['product_hover_color']) ? $instance['product_hover_color'] : '#2271b1';
        $background_color = !empty($instance['background_color']) ? $instance['background_color'] : '#ffffff';
        $border_color = !empty($instance['border_color']) ? $instance['border_color'] : '#e0e0e0';
        
        // Generate unique widget ID for styling
        $widget_id = $args['widget_id'];
        
        // Store show_count flag for CSS
        $this->show_count_flag = $show_count;
        
        echo $args['before_widget'];
        
        // Add inline styles
        $this->add_inline_styles($widget_id, $heading_font_size, $heading_color, $product_font_size, $product_color, $product_hover_color, $background_color, $border_color);
        
        if (!empty($title)) {
            echo $args['before_title'] . apply_filters('widget_title', $title) . $args['after_title'];
        }
        
        $this->display_categories($show_count, $hide_empty, $orderby, $order, $exclude_cats, $show_subcats, $enable_accordion, $widget_id);
        
        echo $args['after_widget'];
    }
    
    /**
     * Add inline styles
     */
    private function add_inline_styles($widget_id, $heading_font_size, $heading_color, $product_font_size, $product_color, $product_hover_color, $background_color, $border_color) {
        ?>
        <style type="text/css">
            #<?php echo esc_attr($widget_id); ?> .research-category-sidebar {
                background-color: <?php echo esc_attr($background_color); ?> !important;
                padding: 20px 0px !important;
                padding-left: 0px !important;
                border-radius: 0px !important;
                background: transparent !important;
                border: 0px solid transparent !important;
                box-shadow: none !important;
            }
            
            #<?php echo esc_attr($widget_id); ?> .category-section {
                margin-bottom: 0px !important;
                padding-bottom: 36px !important;
                border-bottom: 0px solid transparent !important;
            }
            
            #<?php echo esc_attr($widget_id); ?> .category-section:last-child {
                border-bottom: none !important;
                margin-bottom: 0 !important;
                padding-bottom: 0 !important;
            }
            
            #<?php echo esc_attr($widget_id); ?> .category-title,
            #<?php echo esc_attr($widget_id); ?> h3.category-title {
                font-size: <?php echo esc_attr($heading_font_size); ?>px !important;
                color: <?php echo esc_attr($heading_color); ?> !important;
                font-weight: 500 !important;
                font-family: 'Roboto', sans-serif !important;
                margin: 0 0 10px 0 !important;
                padding: 0 !important;
                line-height: 21px !important;
            }
            
            #<?php echo esc_attr($widget_id); ?> .product-list,
            #<?php echo esc_attr($widget_id); ?> ul.product-list {
                list-style: none !important;
                padding: 0 !important;
                margin: 0 !important;
            }
            
            #<?php echo esc_attr($widget_id); ?> .product-list li,
            #<?php echo esc_attr($widget_id); ?> ul.product-list li {
                padding: 0 !important;
                border-bottom: none !important;
                border: none !important;
            }
            
            #<?php echo esc_attr($widget_id); ?> .product-list li:last-child,
            #<?php echo esc_attr($widget_id); ?> ul.product-list li:last-child {
                border-bottom: none !important;
            }
            
            #<?php echo esc_attr($widget_id); ?> .product-list a,
            #<?php echo esc_attr($widget_id); ?> ul.product-list li a {
                font-size: <?php echo esc_attr($product_font_size); ?>px !important;
                color: <?php echo esc_attr($product_color); ?> !important;
                text-decoration: none !important;
                transition: color 0.3s ease !important;
                display: inline-block !important;
                font-family: 'Roboto', sans-serif !important;
                font-weight: 400 !important;
                line-height: 23px !important;
                padding-left: 0px !important;
            }
            
            #<?php echo esc_attr($widget_id); ?> .product-list a:before,
            #<?php echo esc_attr($widget_id); ?> ul.product-list li a:before {
                display: none !important;
            }
            
            #<?php echo esc_attr($widget_id); ?> .product-list a:hover,
            #<?php echo esc_attr($widget_id); ?> ul.product-list li a:hover {
                color: <?php echo esc_attr($product_hover_color); ?> !important;
                padding-left: 0px !important;
            }
            
            #<?php echo esc_attr($widget_id); ?> .category-count {
                font-size: 0.85em !important;
                opacity: 0.7 !important;
                display: <?php echo $this->show_count_flag ? 'inline' : 'none'; ?> !important;
            }
            
            #<?php echo esc_attr($widget_id); ?> .accordion-icon {
                margin-right: 10px !important;
                font-weight: bold !important;
                transition: transform 0.3s ease !important;
            }
            
            #<?php echo esc_attr($widget_id); ?> .category-section.active .accordion-icon {
                transform: rotate(45deg) !important;
            }
            
            #<?php echo esc_attr($widget_id); ?> .rcs-accordion-enabled .product-list {
                display: none !important;
                margin-top: 10px !important;
            }
            
            #<?php echo esc_attr($widget_id); ?> .rcs-accordion-enabled .category-section.active .product-list {
                display: block !important;
            }
            
            #<?php echo esc_attr($widget_id); ?> .rcs-accordion-enabled .category-title {
                cursor: pointer !important;
                user-select: none !important;
            }
        </style>
        <?php
    }
    
    /**
     * Display categories
     */
    private function display_categories($show_count, $hide_empty, $orderby, $order, $exclude_cats, $show_subcats, $enable_accordion, $widget_id) {
        // Prepare exclude array
        $exclude_array = array();
        if (!empty($exclude_cats)) {
            $exclude_array = array_map('trim', explode(',', $exclude_cats));
        }
        
        // Get categories
        $cat_args = array(
            'taxonomy'   => 'product_cat',
            'hide_empty' => $hide_empty,
            'parent'     => 0,
            'orderby'    => $orderby,
            'order'      => $order,
        );
        
        if (!empty($exclude_array)) {
            $cat_args['exclude'] = $exclude_array;
        }
        
        $categories = get_terms($cat_args);
        
        if (empty($categories) || is_wp_error($categories)) {
            echo '<p>' . __('No categories found.', 'research-category-sidebar') . '</p>';
            return;
        }
        
        $accordion_class = $enable_accordion ? 'rcs-accordion-enabled' : '';
        
        echo '<div class="research-category-sidebar ' . esc_attr($accordion_class) . '">';
        
        foreach ($categories as $category) {
            $this->display_category_section($category, $show_count, $orderby, $order, $show_subcats, $enable_accordion);
        }
        
        echo '</div>';
    }
    
    /**
     * Display single category section
     */
    private function display_category_section($category, $show_count, $orderby, $order, $show_subcats, $enable_accordion) {
        // Get products in this category
        $product_args = array(
            'post_type'      => 'product',
            'posts_per_page' => -1,
            'tax_query'      => array(
                array(
                    'taxonomy' => 'product_cat',
                    'field'    => 'term_id',
                    'terms'    => $category->term_id,
                    'include_children' => $show_subcats,
                ),
            ),
            'orderby'        => $orderby,
            'order'          => $order,
        );
        
        $products = new WP_Query($product_args);
        
        if (!$products->have_posts()) {
            return;
        }
        
        $count_display = $show_count ? ' <span class="category-count">(' . $products->found_posts . ')</span>' : '';
        $accordion_icon = $enable_accordion ? '<span class="accordion-icon">+</span>' : '';
        
        echo '<div class="category-section">';
        echo '<h3 class="category-title">' . $accordion_icon . esc_html($category->name) . $count_display . '</h3>';
        echo '<ul class="product-list">';
        
        while ($products->have_posts()) {
            $products->the_post();
            echo '<li><a href="' . esc_url(get_permalink()) . '">' . esc_html(get_the_title()) . '</a></li>';
        }
        
        echo '</ul>';
        echo '</div>';
        
        wp_reset_postdata();
    }
    
    /**
     * Back-end widget form
     */
    public function form($instance) {
        // General settings with proper defaults
        $title = isset($instance['title']) ? $instance['title'] : '';
        $show_count = isset($instance['show_count']) ? (bool) $instance['show_count'] : true;
        $enable_accordion = isset($instance['enable_accordion']) ? (bool) $instance['enable_accordion'] : false;
        $hide_empty = isset($instance['hide_empty']) ? (bool) $instance['hide_empty'] : true;
        $orderby = isset($instance['orderby']) ? $instance['orderby'] : 'name';
        $order = isset($instance['order']) ? $instance['order'] : 'ASC';
        $exclude_cats = isset($instance['exclude_categories']) ? $instance['exclude_categories'] : '';
        $show_subcats = isset($instance['show_subcategories']) ? (bool) $instance['show_subcategories'] : false;
        
        // Styling settings with proper defaults
        $heading_font_size = isset($instance['heading_font_size']) ? $instance['heading_font_size'] : '18';
        $heading_color = isset($instance['heading_color']) ? $instance['heading_color'] : '#2271b1';
        $product_font_size = isset($instance['product_font_size']) ? $instance['product_font_size'] : '14';
        $product_color = isset($instance['product_color']) ? $instance['product_color'] : '#333333';
        $product_hover_color = isset($instance['product_hover_color']) ? $instance['product_hover_color'] : '#2271b1';
        $background_color = isset($instance['background_color']) ? $instance['background_color'] : '#ffffff';
        $border_color = isset($instance['border_color']) ? $instance['border_color'] : '#e0e0e0';
        ?>
        
        <p style="border-bottom: 2px solid #ddd; padding-bottom: 10px; margin-bottom: 15px;">
            <strong><?php _e('General Settings', 'research-category-sidebar'); ?></strong>
        </p>
        
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('title')); ?>">
                <?php _e('Title:', 'research-category-sidebar'); ?>
            </label>
            <input class="widefat" id="<?php echo esc_attr($this->get_field_id('title')); ?>" 
                   name="<?php echo esc_attr($this->get_field_name('title')); ?>" type="text" 
                   value="<?php echo esc_attr($title); ?>">
        </p>
        
        <p>
            <input class="checkbox" type="checkbox" <?php checked($show_count); ?> 
                   id="<?php echo esc_attr($this->get_field_id('show_count')); ?>" 
                   name="<?php echo esc_attr($this->get_field_name('show_count')); ?>">
            <label for="<?php echo esc_attr($this->get_field_id('show_count')); ?>">
                <?php _e('Show product count', 'research-category-sidebar'); ?>
            </label>
        </p>
        
        <p>
            <input class="checkbox" type="checkbox" <?php checked($enable_accordion); ?> 
                   id="<?php echo esc_attr($this->get_field_id('enable_accordion')); ?>" 
                   name="<?php echo esc_attr($this->get_field_name('enable_accordion')); ?>">
            <label for="<?php echo esc_attr($this->get_field_id('enable_accordion')); ?>">
                <?php _e('Enable accordion (collapsible)', 'research-category-sidebar'); ?>
            </label>
        </p>
        
        <p>
            <input class="checkbox" type="checkbox" <?php checked($hide_empty); ?> 
                   id="<?php echo esc_attr($this->get_field_id('hide_empty')); ?>" 
                   name="<?php echo esc_attr($this->get_field_name('hide_empty')); ?>">
            <label for="<?php echo esc_attr($this->get_field_id('hide_empty')); ?>">
                <?php _e('Hide empty categories', 'research-category-sidebar'); ?>
            </label>
        </p>
        
        <p>
            <input class="checkbox" type="checkbox" <?php checked($show_subcats); ?> 
                   id="<?php echo esc_attr($this->get_field_id('show_subcategories')); ?>" 
                   name="<?php echo esc_attr($this->get_field_name('show_subcategories')); ?>">
            <label for="<?php echo esc_attr($this->get_field_id('show_subcategories')); ?>">
                <?php _e('Include products from subcategories', 'research-category-sidebar'); ?>
            </label>
        </p>
        
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('orderby')); ?>">
                <?php _e('Order by:', 'research-category-sidebar'); ?>
            </label>
            <select class="widefat" id="<?php echo esc_attr($this->get_field_id('orderby')); ?>" 
                    name="<?php echo esc_attr($this->get_field_name('orderby')); ?>">
                <option value="name" <?php selected($orderby, 'name'); ?>><?php _e('Name', 'research-category-sidebar'); ?></option>
                <option value="title" <?php selected($orderby, 'title'); ?>><?php _e('Title', 'research-category-sidebar'); ?></option>
                <option value="date" <?php selected($orderby, 'date'); ?>><?php _e('Date', 'research-category-sidebar'); ?></option>
                <option value="menu_order" <?php selected($orderby, 'menu_order'); ?>><?php _e('Menu Order', 'research-category-sidebar'); ?></option>
            </select>
        </p>
        
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('order')); ?>">
                <?php _e('Order:', 'research-category-sidebar'); ?>
            </label>
            <select class="widefat" id="<?php echo esc_attr($this->get_field_id('order')); ?>" 
                    name="<?php echo esc_attr($this->get_field_name('order')); ?>">
                <option value="ASC" <?php selected($order, 'ASC'); ?>><?php _e('Ascending', 'research-category-sidebar'); ?></option>
                <option value="DESC" <?php selected($order, 'DESC'); ?>><?php _e('Descending', 'research-category-sidebar'); ?></option>
            </select>
        </p>
        
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('exclude_categories')); ?>">
                <?php _e('Exclude categories (comma-separated IDs):', 'research-category-sidebar'); ?>
            </label>
            <input class="widefat" id="<?php echo esc_attr($this->get_field_id('exclude_categories')); ?>" 
                   name="<?php echo esc_attr($this->get_field_name('exclude_categories')); ?>" type="text" 
                   value="<?php echo esc_attr($exclude_cats); ?>" 
                   placeholder="15, 23, 45">
            <small><?php _e('Find category IDs in Products > Categories', 'research-category-sidebar'); ?></small>
        </p>
        
        <p style="border-bottom: 2px solid #ddd; padding-bottom: 10px; margin-top: 20px; margin-bottom: 15px;">
            <strong><?php _e('Styling Settings', 'research-category-sidebar'); ?></strong>
        </p>
        
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('heading_font_size')); ?>">
                <?php _e('Heading Font Size (px):', 'research-category-sidebar'); ?>
            </label>
            <input class="widefat" id="<?php echo esc_attr($this->get_field_id('heading_font_size')); ?>" 
                   name="<?php echo esc_attr($this->get_field_name('heading_font_size')); ?>" type="number" 
                   value="<?php echo esc_attr($heading_font_size); ?>" min="10" max="40">
        </p>
        
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('heading_color')); ?>">
                <?php _e('Heading Color:', 'research-category-sidebar'); ?>
            </label>
            <input class="widefat color-picker" id="<?php echo esc_attr($this->get_field_id('heading_color')); ?>" 
                   name="<?php echo esc_attr($this->get_field_name('heading_color')); ?>" type="text" 
                   value="<?php echo esc_attr($heading_color); ?>">
        </p>
        
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('product_font_size')); ?>">
                <?php _e('Product Font Size (px):', 'research-category-sidebar'); ?>
            </label>
            <input class="widefat" id="<?php echo esc_attr($this->get_field_id('product_font_size')); ?>" 
                   name="<?php echo esc_attr($this->get_field_name('product_font_size')); ?>" type="number" 
                   value="<?php echo esc_attr($product_font_size); ?>" min="10" max="30">
        </p>
        
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('product_color')); ?>">
                <?php _e('Product Link Color:', 'research-category-sidebar'); ?>
            </label>
            <input class="widefat color-picker" id="<?php echo esc_attr($this->get_field_id('product_color')); ?>" 
                   name="<?php echo esc_attr($this->get_field_name('product_color')); ?>" type="text" 
                   value="<?php echo esc_attr($product_color); ?>">
        </p>
        
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('product_hover_color')); ?>">
                <?php _e('Product Link Hover Color:', 'research-category-sidebar'); ?>
            </label>
            <input class="widefat color-picker" id="<?php echo esc_attr($this->get_field_id('product_hover_color')); ?>" 
                   name="<?php echo esc_attr($this->get_field_name('product_hover_color')); ?>" type="text" 
                   value="<?php echo esc_attr($product_hover_color); ?>">
        </p>
        
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('background_color')); ?>">
                <?php _e('Background Color:', 'research-category-sidebar'); ?>
            </label>
            <input class="widefat color-picker" id="<?php echo esc_attr($this->get_field_id('background_color')); ?>" 
                   name="<?php echo esc_attr($this->get_field_name('background_color')); ?>" type="text" 
                   value="<?php echo esc_attr($background_color); ?>">
        </p>
        
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('border_color')); ?>">
                <?php _e('Border Color:', 'research-category-sidebar'); ?>
            </label>
            <input class="widefat color-picker" id="<?php echo esc_attr($this->get_field_id('border_color')); ?>" 
                   name="<?php echo esc_attr($this->get_field_name('border_color')); ?>" type="text" 
                   value="<?php echo esc_attr($border_color); ?>">
        </p>
        
        <?php
    }
    
    /**
     * Update widget settings
     */
    public function update($new_instance, $old_instance) {
        $instance = array();
        
        // General settings
        $instance['title'] = (!empty($new_instance['title'])) ? sanitize_text_field($new_instance['title']) : '';
        $instance['show_count'] = !empty($new_instance['show_count']) ? 1 : 0;
        $instance['enable_accordion'] = !empty($new_instance['enable_accordion']) ? 1 : 0;
        $instance['hide_empty'] = !empty($new_instance['hide_empty']) ? 1 : 0;
        $instance['show_subcategories'] = !empty($new_instance['show_subcategories']) ? 1 : 0;
        $instance['orderby'] = isset($new_instance['orderby']) ? sanitize_text_field($new_instance['orderby']) : 'name';
        $instance['order'] = isset($new_instance['order']) ? sanitize_text_field($new_instance['order']) : 'ASC';
        $instance['exclude_categories'] = isset($new_instance['exclude_categories']) ? sanitize_text_field($new_instance['exclude_categories']) : '';
        
        // Styling settings - properly handle numeric values including 0
        $instance['heading_font_size'] = isset($new_instance['heading_font_size']) && $new_instance['heading_font_size'] !== '' ? absint($new_instance['heading_font_size']) : 18;
        $instance['product_font_size'] = isset($new_instance['product_font_size']) && $new_instance['product_font_size'] !== '' ? absint($new_instance['product_font_size']) : 14;
        
        // Handle color values
        $instance['heading_color'] = !empty($new_instance['heading_color']) ? sanitize_hex_color($new_instance['heading_color']) : '#2271b1';
        $instance['product_color'] = !empty($new_instance['product_color']) ? sanitize_hex_color($new_instance['product_color']) : '#333333';
        $instance['product_hover_color'] = !empty($new_instance['product_hover_color']) ? sanitize_hex_color($new_instance['product_hover_color']) : '#2271b1';
        $instance['background_color'] = !empty($new_instance['background_color']) ? sanitize_hex_color($new_instance['background_color']) : '#ffffff';
        $instance['border_color'] = !empty($new_instance['border_color']) ? sanitize_hex_color($new_instance['border_color']) : '#e0e0e0';
        
        return $instance;
    }
}
