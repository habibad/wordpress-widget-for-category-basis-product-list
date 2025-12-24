# Research Category Sidebar Plugin - Installation & Usage Guide

## Overview
This plugin creates a customizable sidebar widget that displays WooCommerce product categories with their products. Perfect for research peptide sites and stores that need organized product listings.

## Features

### ✅ Full Styling Control
- **Heading customization**: Font size (10-40px) and color
- **Product link customization**: Font size (10-30px) and color  
- **Hover effects**: Customizable hover colors
- **Layout control**: Background color and border color options
- **All product names are clickable** and link to product pages

### ✅ Display Options
- Show/hide product counts
- Enable accordion (collapsible) functionality
- Hide empty categories
- Include/exclude subcategories
- Exclude specific categories by ID
- Custom ordering (name, title, date, menu order)
- Sort ascending or descending

### ✅ Implementation Methods
- Drag-and-drop widget
- Shortcode support
- Template function
- No coding required

## Installation

### Method 1: WordPress Admin (Recommended)
1. Download the `research-category-sidebar` folder
2. Zip the entire folder
3. Go to WordPress Admin > Plugins > Add New > Upload Plugin
4. Choose the zip file and click "Install Now"
5. Activate the plugin

### Method 2: FTP Upload
1. Download the `research-category-sidebar` folder
2. Upload via FTP to `/wp-content/plugins/`
3. Go to WordPress Admin > Plugins
4. Activate "Research Category Sidebar"

### Method 3: Direct Upload
1. Access your server via FTP/cPanel
2. Navigate to `/wp-content/plugins/`
3. Upload the entire `research-category-sidebar` folder
4. Activate in WordPress Admin > Plugins

## File Structure

```
research-category-sidebar/
├── research-category-sidebar.php (main plugin file)
├── readme.txt (WordPress readme)
├── includes/
│   ├── class-widget.php (widget with styling controls)
│   ├── class-settings.php (admin settings with color picker)
│   └── class-shortcode.php (shortcode functionality)
├── assets/
│   ├── css/
│   │   └── style.css (frontend styles)
│   └── js/
│       └── accordion.js (accordion functionality)
```

## Usage

### 1. Widget Usage (Recommended)

**Steps:**
1. Go to **Appearance > Widgets**
2. Find "Research Category Sidebar" widget
3. Drag it to your desired sidebar area
4. Configure settings:

**General Settings:**
- Title (optional)
- Show product count ✓
- Enable accordion ✓
- Hide empty categories ✓
- Include subcategories ✓
- Order by (name, title, date, menu order)
- Order (ascending/descending)
- Exclude categories (comma-separated IDs)

**Styling Settings:**
- Heading Font Size (default: 18px)
- Heading Color (default: #2271b1)
- Product Font Size (default: 14px)
- Product Link Color (default: #333333)
- Product Hover Color (default: #2271b1)
- Background Color (default: #ffffff)
- Border Color (default: #e0e0e0)

5. Click "Save"

### 2. Shortcode Usage

**Basic shortcode:**
```
[research_categories]
```

**With parameters:**
```
[research_categories show_count="true" enable_accordion="true" orderby="name" order="ASC"]
```

**All shortcode parameters:**
- `show_count` - true/false (default: true)
- `enable_accordion` - true/false (default: false)  
- `hide_empty` - true/false (default: true)
- `orderby` - name/title/date/menu_order (default: name)
- `order` - ASC/DESC (default: ASC)
- `exclude` - comma-separated category IDs
- `show_subcategories` - true/false (default: false)

**Usage locations:**
- Posts and pages
- Text widgets
- Page builders (Elementor, Gutenberg, etc.)

### 3. Template Function

Add this to your theme files:

```php
<?php echo do_shortcode('[research_categories]'); ?>
```

**Common locations:**
- `sidebar.php`
- `page.php`  
- `single-product.php`
- Custom templates

## Configuration Examples

### Example 1: Simple Product List
```
Title: Shop by Category
✓ Show product count
☐ Enable accordion
✓ Hide empty categories
Order by: Name
Order: Ascending
```

### Example 2: Collapsible Sections
```
Title: Product Categories
✓ Show product count
✓ Enable accordion
✓ Hide empty categories
✓ Include subcategories
Order by: Menu Order
```

### Example 3: Custom Styling
```
Heading Font Size: 20px
Heading Color: #003366 (navy blue)
Product Font Size: 15px
Product Color: #444444 (dark gray)
Product Hover Color: #0066cc (bright blue)
Background Color: #f9f9f9 (light gray)
Border Color: #dddddd (gray)
```

## Finding Category IDs

To exclude specific categories:

1. Go to **Products > Categories**
2. Hover over a category name
3. Look at the URL in the browser status bar
4. The ID is shown as `tag_ID=XX`
5. Example: `tag_ID=15` means the category ID is 15

To exclude multiple categories:
```
Exclude Categories: 15, 23, 45
```

## Styling Tips

### Color Schemes

**Professional Blue:**
- Heading: #2271b1
- Product Links: #333333
- Hover: #135e96
- Background: #ffffff
- Border: #e0e0e0

**Scientific Green:**
- Heading: #2d5016
- Product Links: #3d3d3d
- Hover: #5c8a3d
- Background: #f5f8f3
- Border: #c5d9b5

**Modern Dark:**
- Heading: #1a1a1a
- Product Links: #4a4a4a
- Hover: #007bff
- Background: #ffffff
- Border: #d1d1d1

### Font Size Recommendations

**For Sidebars:**
- Heading: 16-18px
- Products: 13-14px

**For Wide Areas:**
- Heading: 20-24px
- Products: 15-16px

## Troubleshooting

### Issue: Widget not showing
**Solution:**  
- Ensure WooCommerce is installed and active
- Check if you have product categories created
- Verify categories have products

### Issue: Colors not changing
**Solution:**
- Clear browser cache
- Clear WordPress cache (if using cache plugin)
- Check if theme CSS is overriding styles

### Issue: Products not clickable
**Solution:**
- This shouldn't happen - all product names are automatically linked
- Clear cache and check again
- Verify products are published

### Issue: Accordion not working
**Solution:**
- Ensure "Enable accordion" is checked
- Clear browser cache
- Check browser console for JavaScript errors

## Advanced Customization

### Custom CSS

Add to your theme's `style.css` or Customizer > Additional CSS:

```css
/* Custom spacing */
.research-category-sidebar {
    padding: 25px !important;
}

/* Custom product list style */
.product-list li {
    padding: 10px 0 !important;
}

/* Custom hover effect */
.product-list a:hover {
    text-decoration: underline !important;
}
```

### Multiple Widgets

You can add multiple instances of the widget with different settings:
1. Each widget can have its own styling
2. Each widget can show different categories (using exclude option)
3. Each widget can have different ordering

## Support & Updates

For questions, bug reports, or feature requests:
- Visit: https://nationalsciencelabs.com/support
- Check the plugin settings page for usage tips

## Requirements

- WordPress 5.0 or higher
- PHP 7.2 or higher
- WooCommerce 3.0 or higher
- Active theme with sidebar support

## License

GPL v2 or later
