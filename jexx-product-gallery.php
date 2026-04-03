<?php
/**
 * Plugin Name: Jexx Product Gallery
 * Plugin URI: https://3deco.studio
 * Description: Ultimate E-commerce Product Gallery for Elementor & WooCommerce - Optimized for mobile, speed, and conversions. Native Perfmatters & LiteSpeed compatibility.
 * Version: 2.8.0
 * Author: 3Deco Studio
 * Author URI: https://3deco.studio
 * Text Domain: jexx-product-gallery
 * Domain Path: /languages
 * Requires at least: 6.0
 * Tested up to: 6.9
 * Requires PHP: 8.0
 * WC requires at least: 8.0
 * WC tested up to: 10.5
 * Elementor tested up to: 3.35
 * Update URI: false
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 */

if (!defined('ABSPATH')) {
    exit;
}

// Plugin constants
define('JEXX_PG_VERSION', '2.8.0');
define('JEXX_PG_FILE', __FILE__);
define('JEXX_PG_PATH', plugin_dir_path(__FILE__));
define('JEXX_PG_URL', plugin_dir_url(__FILE__));
define('JEXX_PG_ASSETS', JEXX_PG_URL . 'assets/');

/**
 * Main Plugin Class
 */
final class Jexx_Product_Gallery {
    
    private static $instance = null;
    
    public static function instance() {
        if (is_null(self::$instance)) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    private function __construct() {
        // Declare WooCommerce HPOS compatibility
        add_action('before_woocommerce_init', function() {
            if (class_exists(\Automattic\WooCommerce\Utilities\FeaturesUtil::class)) {
                \Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility(
                    'custom_order_tables',
                    __FILE__,
                    true
                );
            }
        });
        
        // Check dependencies
        add_action('plugins_loaded', [$this, 'init']);
        
        // Register activation/deactivation hooks
        register_activation_hook(__FILE__, [$this, 'activate']);
        register_deactivation_hook(__FILE__, [$this, 'deactivate']);
    }
    
    public function init() {
        // Check if Elementor is active
        if (!did_action('elementor/loaded')) {
            add_action('admin_notices', [$this, 'admin_notice_missing_elementor']);
            return;
        }
        
        // Check if WooCommerce is active
        if (!class_exists('WooCommerce')) {
            add_action('admin_notices', [$this, 'admin_notice_missing_woocommerce']);
            return;
        }
        
        // Load textdomain
        load_plugin_textdomain('jexx-product-gallery', false, dirname(plugin_basename(__FILE__)) . '/languages');
        
        // Initialize plugin components
        $this->includes();
        $this->init_hooks();
    }
    
    private function includes() {
        // Core classes
        require_once JEXX_PG_PATH . 'includes/class-runtime.php';
        require_once JEXX_PG_PATH . 'includes/class-assets.php';
        require_once JEXX_PG_PATH . 'includes/class-lazy-load-compat.php';
        require_once JEXX_PG_PATH . 'includes/class-image-optimizer-compat.php';
        require_once JEXX_PG_PATH . 'includes/class-variation-images.php';
        require_once JEXX_PG_PATH . 'includes/class-meta-parser.php';
        require_once JEXX_PG_PATH . 'includes/class-ajax-handler.php';
        require_once JEXX_PG_PATH . 'includes/class-debug.php';
        require_once JEXX_PG_PATH . 'includes/class-lcp-preload.php';
        
        // Admin
        if (is_admin()) {
            require_once JEXX_PG_PATH . 'includes/admin/class-settings.php';
            require_once JEXX_PG_PATH . 'includes/admin/class-product-meta.php';
            require_once JEXX_PG_PATH . 'includes/admin/class-migration.php';
        }
    }
    
    private function init_hooks() {
        // Register Elementor widgets
        add_action('elementor/widgets/register', [$this, 'register_widgets']);
        
        // Register widget categories
        add_action('elementor/elements/categories_registered', [$this, 'register_categories']);
        
        // CRITICAL FIX: Register assets early for BOTH frontend AND editor
        // This ensures Elementor editor can enqueue registered handles
        add_action('wp_enqueue_scripts', [$this, 'register_assets'], 5);
        add_action('elementor/editor/after_enqueue_scripts', [$this, 'register_assets'], 5);
        
        // Always available (frontend + editor + AJAX)
        Jexx_PG_Variation_Images::instance();
        Jexx_PG_Ajax_Handler::instance();

        // Admin-only components
        if (is_admin()) {
            \Jexx_Product_Gallery\Admin\Settings::get_instance();
            \Jexx_Product_Gallery\Admin\Product_Meta::instance();
            \Jexx_Product_Gallery\Admin\Migration::instance();
        }

        // Initialize frontend on wp hook
        add_action('wp', [$this, 'init_frontend']);

        // v2.3.1: Output critical CSS in <head> to prevent FOUC on first paint.
        // Priority 8 = before theme stylesheets, ensuring gallery layout is
        // correct before images render.
        add_action('wp_head', [$this, 'print_v2_critical_css_head'], 8);
        
        // v2.3.10: Make V2 CSS non-blocking via media="print" hack
        // Registered here (not in register_assets) so it fires exactly once per request.
        add_filter('style_loader_tag', [$this, 'defer_non_critical_css'], 10, 4);

        // Guarantee jexxPGSettings is available whenever core JS loads
        add_action('wp_enqueue_scripts', [$this, 'localize_settings_guaranteed'], 20);

        // Debug diagnostics (admin users only, works on frontend + editor)
        Jexx_PG_Debug::instance();
    }

    /**
     * Output V2 critical CSS in <head> for FOUC prevention.
     * 
     * Without this, images render full-size and stacked before the external
     * stylesheet loads, causing a visible flash (FOUC) and layout shift (CLS).
     * 
     * @since 2.3.1
     */
    public function print_v2_critical_css_head() {
        // Only output on product pages or pages likely to have the gallery widget
        if (!is_singular('product') && !is_singular()) {
            return;
        }

        // Use expanded critical CSS from Assets class (includes thumbnail loading states)
        echo '<style id="jexx-pg-critical">';
        echo Jexx_PG_Assets::get_critical_css();
        echo '</style>' . "\n";
    }

    public function init_frontend() {
        // Don't initialize on admin pages, cart, checkout, etc.
        if (Jexx_PG_Runtime::is_blocked_context()) {
            return;
        }

        // Initialize compatibility layers for frontend only
        Jexx_PG_Lazy_Load_Compat::instance();
        Jexx_PG_Image_Optimizer_Compat::instance();
        
        // Initialize LCP preload handler (eliminates resource load delay)
        Jexx_PG_LCP_Preload::instance();
        
        // Variation payload output
        add_action('wp_footer', ['Jexx_PG_Runtime', 'print_variation_payloads'], 5);
        add_action('wp_footer', ['Jexx_PG_Runtime', 'maybe_print_debug_log'], 20);
    }

    /**
     * Ensure jexxPGSettings is always defined when core JS loads.
     * Runs at priority 20 on wp_enqueue_scripts — after widgets have enqueued their deps.
     * 
     * @since 2.0.4
     */
    public function localize_settings_guaranteed() {
        if (Jexx_PG_Runtime::is_blocked_context()) {
            return;
        }

        // Localize via WP API (attaches to jexx-pg-core handle)
        Jexx_PG_Runtime::localize_frontend_settings();

        // Hard fallback: if jexx-pg-core is enqueued, add an inline guarantee
        if (wp_script_is('jexx-pg-core', 'enqueued') || wp_script_is('jexx-pg-core', 'registered')) {
            wp_add_inline_script(
                'jexx-pg-core',
                'window.jexxPGSettings = window.jexxPGSettings || {};',
                'before'
            );
        }
    }
    
    public function register_categories($elements_manager) {
        $elements_manager->add_category(
            'jexx-product-gallery',
            [
                'title' => esc_html__('Jexx Product Gallery', 'jexx-product-gallery'),
                'icon' => 'eicon-gallery-grid',
            ]
        );
    }
    
    public function register_widgets($widgets_manager) {
        // Get widget toggle settings
        // NOTE: Use literal option name — the Settings class is only loaded in admin context,
        // but this method also fires in the Elementor preview iframe (frontend).
        $settings = get_option('jexx_product_gallery_settings', []);
        $widget_toggles = isset($settings['widgets']) ? $settings['widgets'] : [];
        
        // Helper: check if widget is enabled (default to true if not set)
        $is_enabled = function($key) use ($widget_toggles) {
            return !isset($widget_toggles[$key]) || !empty($widget_toggles[$key]);
        };
        
        // ===================================
        // v1.9.0 - PERFORMANCE & MOBILE-FIRST
        // ===================================
        
        // Product Gallery V2 - All-in-one (NEW) — Always enabled (primary widget)
        if ($is_enabled('product_gallery')) {
            require_once JEXX_PG_PATH . 'widgets/class-widget-product-gallery-v2.php';
            $widgets_manager->register(new \Jexx_Product_Gallery\Widgets\Widget_Product_Gallery_V2());
        }
        
        // Custom Gallery - Marketing Content (NEW)
        if ($is_enabled('custom_gallery')) {
            require_once JEXX_PG_PATH . 'widgets/class-widget-custom-gallery.php';
            $widgets_manager->register(new \Jexx_Product_Gallery\Widgets\Widget_Custom_Gallery());
        }
        
        // Dynamic Gallery - Meta Field Integration + A/B Testing (NEW v2.6.0)
        if ($is_enabled('dynamic_gallery')) {
            require_once JEXX_PG_PATH . 'widgets/class-widget-dynamic-gallery.php';
            $widgets_manager->register(new \Jexx_Product_Gallery\Widgets\Widget_Dynamic_Gallery());
        }
        
        // ===================================
        // LEGACY WIDGETS (Backwards Compatibility)
        // ===================================
        
        // Original Product Gallery (Deprecated - use V2)
        // DISABLED: Causes duplicate widgets in Elementor. Use V2 instead.
        // if ($is_enabled('product_gallery')) {
        //     require_once JEXX_PG_PATH . 'widgets/class-widget-product-gallery.php';
        //     $widgets_manager->register(new \Jexx_Product_Gallery\Widgets\Widget_Product_Gallery());
        // }
        
        // Gallery Slider (Deprecated - use Custom Gallery)
        if ($is_enabled('gallery_slider')) {
            require_once JEXX_PG_PATH . 'widgets/class-widget-gallery-slider.php';
            $widgets_manager->register(new \Jexx_Product_Gallery\Widgets\Widget_Gallery_Slider());
        }
        
        // Gallery Grid
        if ($is_enabled('gallery_grid')) {
            require_once JEXX_PG_PATH . 'widgets/class-widget-gallery-grid.php';
            $widgets_manager->register(new \Jexx_Product_Gallery\Widgets\Widget_Gallery_Grid());
        }
        
        // Thumbnail Navigator (Deprecated - merged into Product Gallery V2)
        if ($is_enabled('thumbnail_navigator')) {
            require_once JEXX_PG_PATH . 'widgets/class-widget-thumbnail-navigator.php';
            $widgets_manager->register(new \Jexx_Product_Gallery\Widgets\Widget_Thumbnail_Navigator());
        }
        
        // Zoom Widget (Deprecated - merged into Product Gallery V2)
        if ($is_enabled('zoom')) {
            require_once JEXX_PG_PATH . 'widgets/class-widget-zoom.php';
            $widgets_manager->register(new \Jexx_Product_Gallery\Widgets\Widget_Zoom());
        }
        
        // ===================================
        // SPECIALIZED WIDGETS (Active)
        // ===================================
        
        // 360 View Widget
        if ($is_enabled('360_view')) {
            require_once JEXX_PG_PATH . 'widgets/class-widget-360-view.php';
            $widgets_manager->register(new \Jexx_Product_Gallery\Widgets\Widget_360_View());
        }
        
        // Video Gallery Widget
        if ($is_enabled('video_gallery')) {
            require_once JEXX_PG_PATH . 'widgets/class-widget-video-gallery.php';
            $widgets_manager->register(new \Jexx_Product_Gallery\Widgets\Widget_Video_Gallery());
        }
    }
    
    /**
     * Register all plugin assets (styles and scripts)
     * 
     * CRITICAL: This is called early via wp_enqueue_scripts AND elementor/editor hooks
     * to ensure assets are registered in BOTH frontend and editor contexts.
     * 
     * Widgets then enqueue what they need via get_script_depends() / get_style_depends()
     * 
     * @since 1.9.0 Fixed editor compatibility
     */
    public function register_assets() {
        // ===================================
        // v1.9.0 - PERFORMANCE OPTIMIZED ASSETS
        // ===================================
        
        // Product Gallery V2 CSS (NEW)
        wp_register_style(
            'jexx-pg-v2',
            JEXX_PG_ASSETS . 'css/product-gallery-v2.css',
            [],
            JEXX_PG_VERSION,
            'all'
        );
        
        // v2.3.10: Make V2 CSS non-blocking via media="print" hack
        // Critical CSS is already inline, so full CSS can load async
        // Note: add_filter(style_loader_tag) is registered in init_hooks() to ensure it fires exactly once.
        
        // Custom Gallery CSS (NEW)
        wp_register_style(
            'jexx-cg',
            JEXX_PG_ASSETS . 'css/custom-gallery.css',
            [],
            JEXX_PG_VERSION
        );
        
        // Product Gallery V2 JS (NEW)
        wp_register_script(
            'jexx-pg-v2',
            JEXX_PG_ASSETS . 'js/product-gallery-v2.js',
            ['jexx-pg-core'],
            JEXX_PG_VERSION,
            true
        );
        
        // Custom Gallery JS (NEW)
        wp_register_script(
            'jexx-cg',
            JEXX_PG_ASSETS . 'js/custom-gallery.js',
            ['jexx-pg-core'],
            JEXX_PG_VERSION,
            true
        );
        
        // Dynamic Gallery CSS (v2.6.0 - Meta field integration + A/B testing)
        wp_register_style(
            'jexx-dg',
            JEXX_PG_ASSETS . 'css/dynamic-gallery.css',
            ['jexx-cg'],
            JEXX_PG_VERSION
        );
        
        // Dynamic Gallery JS (v2.6.0)
        wp_register_script(
            'jexx-dg',
            JEXX_PG_ASSETS . 'js/dynamic-gallery.js',
            ['jexx-pg-core', 'jexx-cg'],
            JEXX_PG_VERSION,
            true
        );
        
        // ===================================
        // LEGACY ASSETS (Backwards Compatibility)
        // ===================================
        
        // Main gallery CSS
        wp_register_style(
            'jexx-pg-main',
            JEXX_PG_ASSETS . 'css/jexx-product-gallery.css',
            [],
            JEXX_PG_VERSION
        );
        
        // Mobile-optimized CSS
        wp_register_style(
            'jexx-pg-mobile',
            JEXX_PG_ASSETS . 'css/jexx-mobile.css',
            ['jexx-pg-main'],
            JEXX_PG_VERSION,
            '(max-width: 1024px)'
        );
        
        // Lightbox CSS
        wp_register_style(
            'jexx-pg-lightbox',
            JEXX_PG_ASSETS . 'css/jexx-lightbox.css',
            [],
            JEXX_PG_VERSION
        );
        
        // Core JS - No dependencies for maximum speed
        wp_register_script(
            'jexx-pg-core',
            JEXX_PG_ASSETS . 'js/jexx-core.js',
            [],
            JEXX_PG_VERSION,
            true
        );
        
        // Gallery JS
        wp_register_script(
            'jexx-pg-gallery',
            JEXX_PG_ASSETS . 'js/jexx-gallery.js',
            ['jexx-pg-core'],
            JEXX_PG_VERSION,
            true
        );
        
        // 360 View JS
        wp_register_script(
            'jexx-pg-360',
            JEXX_PG_ASSETS . 'js/jexx-360.js',
            ['jexx-pg-core'],
            JEXX_PG_VERSION,
            true
        );
        
        // Zoom JS
        wp_register_script(
            'jexx-pg-zoom',
            JEXX_PG_ASSETS . 'js/jexx-zoom.js',
            ['jexx-pg-core'],
            JEXX_PG_VERSION,
            true
        );
        
        // Lightbox JS
        wp_register_script(
            'jexx-pg-lightbox',
            JEXX_PG_ASSETS . 'js/jexx-lightbox.js',
            ['jexx-pg-core'],
            JEXX_PG_VERSION,
            true
        );
        
        // ===================================
        // SPECIALIZED WIDGET ASSETS
        // ===================================
        
        // 360 View CSS
        wp_register_style(
            'jexx-pg-360-view',
            JEXX_PG_ASSETS . 'css/jexx-360-view.css',
            [],
            JEXX_PG_VERSION
        );
        
        // Slider CSS (for Gallery Slider widget)
        wp_register_style(
            'jexx-pg-slider',
            JEXX_PG_ASSETS . 'css/jexx-slider.css',
            [],
            JEXX_PG_VERSION
        );
        
        // Gallery Grid CSS (v2.7.1)
        wp_register_style(
            'jexx-pg-grid',
            JEXX_PG_ASSETS . 'css/gallery-grid.css',
            [],
            JEXX_PG_VERSION
        );
        
        // Gallery Grid JS - Lightbox integration (v2.7.1)
        wp_register_script(
            'jexx-pg-grid',
            JEXX_PG_ASSETS . 'js/gallery-grid.js',
            ['jexx-pg-lightbox'],
            JEXX_PG_VERSION,
            true
        );
        
    }
    
    
    public function activate() {
        // Create custom tables if needed
        $this->create_tables();
        
        // Set default options
        $this->set_default_options();
        
        // Flush rewrite rules
        flush_rewrite_rules();
    }
    
    public function deactivate() {
        flush_rewrite_rules();
    }
    
    private function create_tables() {
        global $wpdb;
        
        $charset_collate = $wpdb->get_charset_collate();
        
        // Table for 360 image sequences
        $table_name = $wpdb->prefix . 'jexx_pg_360_sequences';
        
        $sql = "CREATE TABLE IF NOT EXISTS $table_name (
            id bigint(20) NOT NULL AUTO_INCREMENT,
            product_id bigint(20) NOT NULL,
            sequence_name varchar(255) NOT NULL,
            images longtext NOT NULL,
            settings longtext,
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY product_id (product_id)
        ) $charset_collate;";
        
        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        dbDelta($sql);
    }
    
    private function set_default_options() {
        $defaults = [
            'enable_lazy_load_compat' => true,
            'enable_webp_support' => true,
            'enable_avif_support' => true,
            'zoom_level' => 2,
            'mobile_swipe_threshold' => 30,
            'lightbox_animation' => 'fade',
            'preload_adjacent' => true,
            '360_auto_rotate' => false,
            '360_rotate_speed' => 10,
            'video_autoplay' => false,
            'video_lazy_load' => true,
        ];
        
        foreach ($defaults as $key => $value) {
            if (get_option('jexx_pg_' . $key) === false) {
                update_option('jexx_pg_' . $key, $value);
            }
        }
    }
    
    /**
     * Defer non-critical CSS for better LCP performance
     * v2.3.10 - Reduces render-blocking CSS impact
     * 
     * Strategy: Critical CSS is inline in <head>, full CSS loads async via media="print" hack
     * This eliminates the 2.030ms "Vertraging bij element renderen" from PageSpeed Insights
     * 
     * @param string $html   The link tag for the enqueued style
     * @param string $handle The style's registered handle
     * @param string $href   The stylesheet's source URL
     * @param string $media  The stylesheet's media attribute
     * @return string Modified link tag
     */
    public function defer_non_critical_css($html, $handle, $href, $media) {
        // Only defer plugin's main CSS files
        $defer_handles = ['jexx-pg-v2', 'jexx-pg-lightbox'];
        
        if (!in_array($handle, $defer_handles, true)) {
            return $html;
        }
        
        // Don't defer in Elementor editor (breaks live preview)
        if (Jexx_PG_Runtime::is_elementor_editor()) {
            return $html;
        }
        
        // Don't defer on admin pages
        if (is_admin()) {
            return $html;
        }
        
        // Async loading pattern: media="print" onload="this.media='all'"
        // Browser loads it async (print media doesn't block render)
        // onload switches to 'all' media when loaded
        $html = str_replace(
            "media='{$media}'",
            "media='print' onload=\"this.media='all'\"",
            $html
        );
        
        // Add noscript fallback for browsers without JS
        $noscript = '<noscript><link rel="stylesheet" href="' . esc_url($href) . '" media="all"></noscript>';
        
        return $html . $noscript;
    }
    
    public function admin_notice_missing_elementor() {
        if (!current_user_can('activate_plugins')) {
            return;
        }
        
        $message = sprintf(
            /* translators: 1: Plugin name 2: Elementor */
            esc_html__('"%1$s" requires "%2$s" to be installed and activated.', 'jexx-product-gallery'),
            '<strong>' . esc_html__('Jexx Product Gallery', 'jexx-product-gallery') . '</strong>',
            '<strong>' . esc_html__('Elementor', 'jexx-product-gallery') . '</strong>'
        );
        
        printf('<div class="notice notice-warning is-dismissible"><p>%1$s</p></div>', $message);
    }
    
    public function admin_notice_missing_woocommerce() {
        if (!current_user_can('activate_plugins')) {
            return;
        }
        
        $message = sprintf(
            /* translators: 1: Plugin name 2: WooCommerce */
            esc_html__('"%1$s" requires "%2$s" to be installed and activated.', 'jexx-product-gallery'),
            '<strong>' . esc_html__('Jexx Product Gallery', 'jexx-product-gallery') . '</strong>',
            '<strong>' . esc_html__('WooCommerce', 'jexx-product-gallery') . '</strong>'
        );
        
        printf('<div class="notice notice-warning is-dismissible"><p>%1$s</p></div>', $message);
    }
}

// Initialize plugin
function jexx_product_gallery() {
    return Jexx_Product_Gallery::instance();
}

// Start the plugin
jexx_product_gallery();
