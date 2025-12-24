=== Research Category Sidebar ===
Contributors: nationalsciencelabs
Tags: woocommerce, categories, sidebar, widget, products
Requires at least: 5.0
Tested up to: 6.4
Requires PHP: 7.2
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Display WooCommerce product categories with their products in a customizable sidebar widget with full styling controls.

== Description ==

Research Category Sidebar is a powerful WordPress plugin that displays your WooCommerce product categories along with their products in an elegant sidebar widget. Perfect for research peptide sites, supplement stores, or any WooCommerce store that wants to showcase products organized by categories.

= Key Features =

* **Fully Customizable Styling**
  * Heading font size and color control
  * Product link font size and color control
  * Hover color customization
  * Background and border color options
  
* **Smart Display Options**
  * Show/hide product counts
  * Hide empty categories
  * Include/exclude subcategories
  * Exclude specific categories by ID
  * Custom ordering (by name, date, menu order)
  
* **Interactive Features**
  * Optional accordion/collapsible functionality
  * Clickable product names that link to product pages
  * Smooth animations and transitions
  * Responsive design for mobile devices
  
* **Easy Implementation**
  * Drag-and-drop widget
  * Shortcode support
  * Template function for theme integration
  * No coding required

= Usage =

**Widget:**
1. Go to Appearance > Widgets
2. Drag "Research Category Sidebar" to your sidebar
3. Configure settings and styling
4. Save

**Shortcode:**
Basic: `[research_categories]`

With parameters:
`[research_categories show_count="true" enable_accordion="true" orderby="name" order="ASC"]`

**Template:**
`<?php echo do_shortcode('[research_categories]'); ?>`

= Perfect For =

* Research peptide websites
* Supplement stores
* Scientific product catalogs
* Any WooCommerce store with multiple product categories

== Installation ==

1. Upload the `research-category-sidebar` folder to `/wp-content/plugins/`
2. Activate the plugin through the 'Plugins' menu in WordPress
3. Go to Appearance > Widgets and add the "Research Category Sidebar" widget
4. Configure your settings or visit Settings > Category Sidebar for global options

== Frequently Asked Questions ==

= Does this work with any WooCommerce theme? =

Yes! The plugin works with any properly coded WooCommerce theme.

= Can I customize the colors? =

Absolutely! The widget includes color pickers for:
- Heading color
- Product link color
- Product link hover color
- Background color
- Border color

= Can I control font sizes? =

Yes! You can set custom font sizes for both headings and product links.

= Do product names link to the actual products? =

Yes! All product names are clickable and will redirect visitors to the individual product pages.

= Can I exclude certain categories? =

Yes! You can exclude categories by entering their IDs (comma-separated) in the widget settings.

= Does it support subcategories? =

Yes! You can choose to include or exclude products from subcategories.

= What is the accordion feature? =

The accordion feature makes category sections collapsible. Click a category heading to expand/collapse its product list.

== Screenshots ==

1. Widget in sidebar showing multiple product categories
2. Widget configuration options with styling controls
3. Plugin settings page
4. Accordion functionality demonstration

== Changelog ==

= 1.0.0 =
* Initial release
* Full styling customization
* Widget implementation
* Shortcode support
* Accordion functionality
* Responsive design
* Color picker integration
* Font size controls

== Upgrade Notice ==

= 1.0.0 =
Initial release of Research Category Sidebar

== Additional Notes ==

= Shortcode Parameters =

* `show_count` - Show product count (true/false, default: true)
* `enable_accordion` - Enable collapsible sections (true/false, default: false)
* `hide_empty` - Hide categories with no products (true/false, default: true)
* `orderby` - Order categories by (name/title/date/menu_order, default: name)
* `order` - Sort order (ASC/DESC, default: ASC)
* `exclude` - Comma-separated category IDs to exclude
* `show_subcategories` - Include products from subcategories (true/false, default: false)

= Developer Notes =

The plugin follows WordPress coding standards and is fully documented. Developers can extend functionality using standard WordPress hooks and filters.

= Support =

For support, feature requests, or bug reports, please visit:
https://nationalsciencelabs.com/support
