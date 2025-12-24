<?php
/**
 * Shortcode Class
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

class RCS_Shortcode {
    
    /**
     * Constructor
     */
    public function __construct() {
        add_shortcode('research_categories', array($this, 'render_shortcode'));
    }
    
    /**
     * Render shortcode
     */
    public function render_shortcode($atts) {
        // Parse attributes
        $atts = shortcode_atts(array(
            'show_count' => 'true',
            'enable_accordion' => 'false',
            'hide_empty' => 'true',
            'orderby' => 'name',
            'order' => 'ASC',
            'exclude' => '',
            'show_subcategories' => 'false',
        ), $atts, 'research_categories');
        
        // Convert string booleans to actual booleans
        $show_count = filter_var($atts['show_count'], FILTER_VALIDATE_BOOLEAN);
        $enable_accordion = filter_var($atts['enable_accordion'], FILTER_VALIDATE_BOOLEAN);
        $hide_empty = filter_var($atts['hide_empty'], FILTER_VALIDATE_BOOLEAN);
        $show_subcats = filter_var($atts['show_subcategories'], FILTER_VALIDATE_BOOLEAN);
        
        ob_start();
        
        $this->display_categories(
            $show_count,
            $hide_empty,
            $atts['orderby'],
            $atts['order'],
            $atts['exclude'],
            $show_subcats,
            $enable_accordion
        );
        
        return ob_get_clean();
    }
    
    /**
     * Display categories
     */
    private function display_categories($show_count, $hide_empty, $orderby, $order, $exclude_cats, $show_subcats, $enable_accordion) {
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
}
