/**
 * Research Category Sidebar - Accordion Functionality
 */

(function($) {
    'use strict';
    
    $(document).ready(function() {
        initAccordion();
    });
    
    /**
     * Initialize accordion functionality
     */
    function initAccordion() {
        $('.rcs-accordion-enabled .category-title').on('click', function() {
            var $section = $(this).parent('.category-section');
            var $productList = $section.find('.product-list');
            
            // Toggle active class
            $section.toggleClass('active');
            
            // Slide toggle the product list
            $productList.slideToggle(300);
        });
        
        // Optional: Open first category by default
        // $('.rcs-accordion-enabled .category-section:first-child').addClass('active').find('.product-list').show();
    }
    
})(jQuery);
