=== Jexx Product Gallery - WooCommerce Gallery for Elementor ===
Contributors: 3deco
Tags: woocommerce, product gallery, elementor, zoom, 360 view, lightbox, image gallery
Requires at least: 6.0
Tested up to: 6.9
Requires PHP: 8.0
Stable tag: 2.8.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Ultimate WooCommerce product gallery for Elementor with 360° view, zoom, lightbox, video support, and native Perfmatters/LiteSpeed compatibility.

== Description ==

**Jexx Product Gallery** is a premium-quality, performance-optimized product gallery solution for WooCommerce and Elementor. Built from the ground up with Core Web Vitals and mobile experience in mind.

= Key Features =

**🖼️ 9 Specialized Widgets**

* **Product Gallery** - Main gallery with zoom, lightbox, and variation support
* **Custom Gallery** - Marketing content carousel with grid, peek mode, and autoplay
* **Dynamic Gallery** - Product-level lifestyle & process photo galleries with A/B testing
* **360° View** - Interactive product rotation with hotspots and auto-spin
* **Gallery Grid** - Grid/masonry layouts with filtering
* **Gallery Slider** - Advanced slider with multiple transition effects
* **Thumbnail Navigator** - Standalone thumbnail strip widget
* **Video Gallery** - YouTube, Vimeo, and self-hosted video support
* **Zoom Widget** - Standalone zoom functionality

**⚡ Performance Optimized**

* Zero jQuery dependency (saves ~30KB)
* LCP optimization with fetchpriority on the first image
* Compatible with WebP/AVIF optimizers and CDN rewrites
* Lazy loading with automatic Perfmatters/LiteSpeed detection
* Critical CSS inlining option
* Deferred JavaScript loading

**📱 Mobile-First Design**

* Touch gestures: swipe, pinch-to-zoom, tap, double-tap
* Thumb zone navigation for one-handed use
* Velocity-based swipe detection
* Safe area support for notched devices
* Stacked layout option for mobile
* Reduced motion support

**🔌 Seamless Integrations**

* WooCommerce variations (multiple images per variation)
* Perfmatters lazy loading compatibility
* LiteSpeed Cache optimization
* WordPress native lazy load
* WebP/AVIF image optimizers (ShortPixel, Imagify, etc.)
* CDN support

**♿ Accessibility**

* Full keyboard navigation (arrows, ESC, Tab, Space, Home/End)
* ARIA labels, roles, and live regions
* Screen reader announcements
* Focus management and indicators
* High contrast mode support
* Reduced motion preferences

= Requirements =

* WordPress 6.0 or higher
* PHP 8.0 or higher
* WooCommerce 8.0 or higher
* Elementor 3.0 or higher

== Installation ==

1. Upload the plugin files to `/wp-content/plugins/jexx-product-gallery/`
2. Activate the plugin through the 'Plugins' screen in WordPress
3. Go to WooCommerce → Product Gallery to configure settings
4. Edit any page with Elementor and look for "Jexx Product Gallery" widgets

= Quick Start =

1. Edit a product page template with Elementor
2. Search for "Jexx" in the widgets panel
3. Drag the Product Gallery widget to your layout
4. Customize settings in the Elementor panel
5. Preview and publish

== Frequently Asked Questions ==

= Does this work with WooCommerce variable products? =

Yes! The plugin fully supports WooCommerce variations with the ability to assign multiple gallery images to each variation. Images automatically swap when customers select different variations.

= Is it compatible with Perfmatters? =

Yes, the plugin automatically detects Perfmatters and adjusts its lazy loading behavior to work seamlessly without conflicts.

= Does it support WebP and AVIF images? =

Yes. The plugin stays compatible with WebP and AVIF optimizers and lets those plugins handle rewrites for the best format.

= Can I use it without WooCommerce? =

The widgets are designed for WooCommerce product pages, but the Gallery Grid, Gallery Slider, and some other widgets can work with custom image sources on any page.

= Is it RTL compatible? =

Yes, the plugin fully supports RTL (Right-to-Left) languages.

= Does it work with page builders other than Elementor? =

Currently, the plugin is built specifically for Elementor. Support for other builders may be added in future versions.

== Screenshots ==

1. Product Gallery with thumbnails and zoom
2. 360° View widget with hotspots
3. Gallery Grid in masonry layout
4. Mobile swipe gestures
5. Lightbox with touch support
6. Settings page overview
7. Variation gallery admin interface

== Changelog ==

= 2.7.18 =
* Fixed: Custom Gallery navigation drift - prev/next buttons skipped slides due to race condition between goToSlide() and scroll-snap index sync

= 2.7.17 =
* Fixed: CRITICAL - Product Gallery volledig kapot door ReferenceError in destroyLightboxBridge (scope bug v2.7.16)
* Fixed: element_ready hooks draaiden destroy+reinit op frontend, alleen nodig in Elementor editor
* Fixed: Custom Gallery slider desktop prev/next buttons deden niets - scrollIntoView toegevoegd
* Fixed: Gallery Grid element_ready guard en robustere hook registratie

= 2.7.8 =
* Fixed: First image pushed to the right on mobile when Peek Mode is enabled - now uses left-flush pattern (Airbnb/Google Play style)
* Added: Navigation style controls in Style tab - arrow background/hover/icon color, arrow size, dot active/inactive color, dot size
* Added: Hide Pagination on Mobile switcher for both Custom Gallery and Dynamic Gallery
* All navigation style selectors use !important with {{WRAPPER}} specificity to beat Astra/Elementor inline styles

= 2.7.7 =
* Fixed: Pagination dots in Custom Gallery and Dynamic Gallery overridden by Astra theme global button styles (appeared as large colored rectangles)
* Fixed: Progress bar styling overridden by Astra/Elementor global rules
* Fixed: Fraction pagination inheriting Astra typography (font-size, text-transform)
* Fixed: Dynamic Gallery inline critical CSS missing grid/masonry layout rules (display:grid, flex:none)
* Changed: custom-gallery.css pagination dots, progress bar, and fraction styles strengthened with !important and full Astra button reset
* Changed: High contrast mode now properly styles pagination dots

= 2.7.6 =
* Fixed: Nav arrows in Custom Gallery and Dynamic Gallery overridden by Astra theme global button styles (appeared as large green squares)
* Fixed: Added comprehensive button reset with !important to inline critical CSS for both widget types
* Changed: Custom Gallery nav arrows updated to universal dark overlay pattern (consistent with Product Gallery V2)

= 2.7.5 =
* Changed: Critical CSS synchronized with full CSS - counter gains tabular-nums, line-height, user-select; nav disabled state corrected; nav transition and hover selector updated
* Changed: jexx-mobile.css full audit - reduced from 973 to 398 lines (59%), removed 41 dead V1 class names
* Changed: jexx-mobile.css corrected class names to match current widget output (.jexx-video-play, .jexx-slides-wrapper)
* Added: :has() fallback for tablet section (768-1200px) side-thumbnails
* Added: :has() fallback for custom-gallery.css skeleton loading state
* Added: Gallery slider counter aria-live debounce (300ms) matching lightbox pattern
* Fixed: .pot file regenerated with 575 strings (was 225), version 2.7.5

= 2.7.4 =
* Added: aria-live, aria-atomic, role="status" on lightbox counter for screen reader announcements
* Added: Debounced lightbox counter updates (300ms) to prevent excessive screen reader announcements during rapid navigation
* Added: aria-live, aria-atomic, role="status" on gallery slider counter
* Fixed: Gallery slider counter never updated on slide change - .current span now reflects active slide index
* Fixed: jexx-gallery.js missing destroy/cleanup pattern - added stored handler references, destroy function, pagehide cleanup
* Fixed: jexx-gallery.js var usage in setupElementorCompat replaced with const/let
* Fixed: jexx-zoom.js destroy() did not remove event listeners - refactored all handlers to stored references
* Fixed: jexx-360.js destroy() used .bind(this) in removeEventListener (creates new references) - refactored to stored handler references
* Fixed: jexx-360.js body MutationObserver never disconnected - added pagehide cleanup
* Removed: Dead CSS in jexx-mobile.css - .jexx-lightbox-content, .jexx-lightbox-close, .jexx-lightbox--single, .is-swiping, .is-dismissing selectors (no matching JS DOM elements)
* Fixed: jexx-mobile.css .jexx-lightbox-thumbnails renamed to .jexx-lightbox-footer (matching JS DOM output) across 4 media query blocks

= 2.7.3 =
* Changed: Lightbox CSS full BEM-to-flat refactor - all ~88 BEM selectors converted to flat selectors matching JS DOM output (870 to 357 lines, 59% reduction)
* Added: :focus-visible 3-step fallback for lightbox buttons, nav arrows, and thumbnails (deferred from v2.7.2)
* Removed: Dead CSS for share panel, zoom controls, keyboard/swipe hints, caption, content wrapper, animation variants, unused state modifiers
* Found: jexx-mobile.css contains mismatched lightbox selectors (future cleanup)

= 2.7.2 =
* Fixed: Lightbox counter unstyled due to BEM/flat class name mismatch (.jexx-lightbox__counter vs .jexx-lightbox-counter)
* Added: :focus-visible fallbacks (3-step pattern) to 6 CSS files for Safari 14 and older browser accessibility
* Audited: :has() fallbacks confirmed complete, touchstart passive confirmed correct

= 2.7.1 =
* Added: Gallery Grid CSS (gallery-grid.css) with grid layout, masonry, hover effects, overlay, icon, caption styling
* Added: Gallery Grid lightbox integration (gallery-grid.js) - click-to-lightbox for grid items
* Added: Inline critical CSS for Gallery Grid (prevents FOUC with async CSS loading)
* Added: Editor height collapse fix for Gallery Grid
* Fixed: Thumbnail Navigator and Zoom widgets in wrong Elementor category (jexx-pg-main changed to jexx-product-gallery)
* Fixed: jexx-mobile.css grid selectors didn't match Gallery Grid widget render output (.jexx-gallery-grid-item, .jexx-grid-overlay, .jexx-grid-hover-icon)
* Updated: .pot translation file version to 2.7.1

= 2.7.0 =
* Fixed: Gallery Slider JS never loaded (missing jexx-pg-gallery in get_script_depends)
* Fixed: Nav arrows non-functional due to triple class mismatch between PHP, JS, and CSS
* Fixed: Entire jexx-slider.css used BEM selectors that didn't match PHP render output (51 selector groups renamed)
* Fixed: Gallery Slider widget in wrong Elementor category (jexx-pg-main changed to jexx-product-gallery)
* Added: Inline critical CSS for Gallery Slider (prevents FOUC with async CSS loading)
* Added: Editor height collapse fix for Gallery Slider
* Added: Counter styling with dark overlay, backdrop blur, and four position variants

= 2.6.3 - 2.6.11 =
* Multiple incremental fixes and improvements. For the complete changelog of all versions, see CHANGELOG.md.

= 2.6.2 =
* Fixed: Parse error (extra closing brace) in class-widget-dynamic-gallery.php that made the Dynamic Gallery widget unavailable
* Fixed: Custom Gallery widget incorrectly shared toggle key with Gallery Slider — Custom Gallery now has its own 'custom_gallery' toggle
* Fixed: Uninstall cleanup was missing v2.6.0 meta keys (_jexx_lifestyle_gallery, _jexx_lifestyle_gallery_b, _jexx_process_gallery, _jexx_ab_config)
* Fixed: Gallery Slider widget never loaded jexx-slider.css — added jexx-pg-slider to get_style_depends()
* Fixed: captionClass unescaped before innerHTML in dynamic-gallery.js swapImages()
* Fixed: A/B tracking click listener in trackVariantForAddToCart() was never removed — now cleaned up on pagehide
* Improved: add_filter(style_loader_tag) moved from register_assets() to init_hooks() to ensure it fires exactly once per request
* Improved: custom-gallery.js now implements full destroy/cleanup pattern — handlers, IntersectionObserver, and autoplay timers are removed on pagehide and before Elementor reinit

= 2.6.1 =
* FIX: Parse error in class-meta-parser.php (missing method closure caused fatal error on activation)

= 2.6.0 =
* NEW: Dynamic Gallery widget for product-level lifestyle and process photo galleries
* NEW: JEXX Gallery tab in WooCommerce product data panel (lifestyle photos, process repeater, A/B config)
* NEW: A/B testing at product level with GA4 event tracking and cookie-based variant assignment
* NEW: JetEngine migration tool (Settings > Tools) with batch processing, dry run, and progress bar
* NEW: Meta Parser class for standardized meta field access across widget and AJAX contexts
* CHANGE: AJAX endpoint uses gallery_source parameter instead of arbitrary meta field keys

= 2.5.2 =
* Enhancement: Universal dark overlay for counter, nav arrows, and lightbox trigger
* Enhancement: Backdrop blur and text-shadow for reliable contrast on any background
* Fix: Counter CSS custom properties connected to actual consumption points
* Fix: Elementor controls use !important for proper specificity override
* Fix: Critical CSS synchronized with main CSS values

= 2.5.1 =
* Enhancement: Premium multi-layer shadows for UI controls (Material Design elevation 2)
* Enhancement: Soft opacity shadows (0.06-0.12) for high-end look instead of harsh single-layer
* Enhancement: Two-layer shadow system (ambient + key light) for realistic depth
* Enhancement: Enhanced backdrop filter with saturation boost for richer colors
* Enhancement: Hover elevation feedback with dynamic shadow depth
* Fix: Critical CSS synchronized with main CSS for premium shadows

= 2.5.0 =
* SECURITY: Universal dark UI elements (counter, nav, lightbox) work on all backgrounds
* SECURITY: HPOS compatibility declaration for WooCommerce 8.2+
* SECURITY: Improved JSON validation in AJAX handlers
* FIX: Uninstall cleanup key-path corrected
* FIX: Critical CSS synchronized with main CSS (44px nav, universal dark mode)
* Updated: WordPress tested up to 6.9
* Updated: Improved .pot translation file metadata

= 2.4.5 =
* PERFORMANCE: WebP MIME type detection for LCP preload (-200ms to -500ms LCP improvement)
* PERFORMANCE: Critical CSS minified from 3KB to 2KB (-50ms to -100ms FCP improvement)
* PERFORMANCE: Selective thumbnail lazy loading - first 6 eager, rest lazy (-100ms to -200ms on image-heavy products)
* FIX: Eliminated double download when LiteSpeed WebP replacement active
* FIX: Skip unnecessary preconnect to QUIC.cloud CDN
* Expected total impact: +5 to +9 PageSpeed points, -800ms to -1.3s LCP

= 2.4.4 =
* FIX: Thumbnail container CLS - added min-height to prevent ~41px layout shift

= 2.3.x - 2.4.3 =
* For detailed changelog of intermediate versions, see CHANGELOG.md
* Major improvements: Critical CSS system, thumbnail lazy loading optimization, legacy code cleanup

= 2.1.x - 2.2.x =
* For detailed changelog of intermediate versions, see CHANGELOG.md
* Major improvements: Enhanced touch gestures, mobile navigation, lightbox UX refinements

= 2.0.3 =
* FIX: Thumbnails now properly fill gallery width using flex: 1 1 0% (replaced broken calc-based sizing)
* FIX: jexxPGSettings now available in Elementor editor via inline fallback script
* Removed min-width: 64px constraint that caused thumbnail overflow in narrow galleries

= 2.0.2 =
* FIX: Thumbnails now perfectly fill gallery width using count-based CSS calc
* FIX: Lightbox arrows use proper SVG icons instead of text characters
* FIX: All lightbox SVGs have xmlns, display:block, and round stroke caps
* FIX: Lightbox nav buttons properly centered with flexbox

= 2.0.1 =
* FIX: Navigation arrow SVGs render correctly in Elementor editor (added xmlns, explicit dimensions)
* FIX: Arrow icons properly centered with display:block and flex-shrink:0
* FIX: Disabled arrows visible at 30% opacity in editor for design preview
* FIX: Thumbnails auto-fill available gallery width instead of fixed 64px

= 2.0.0 =
* CRITICAL FIX: Fixed Elementor editor crash — jexx-gallery.js accessed elementorFrontend.hooks before initialization
* All JS files now use robust Elementor compatibility with polling fallback
* Debug tool: floating button visible in Elementor editor (admin bar hidden)
* Debug tool: captures console errors for remote diagnostics
* Version numbers synchronized across all files

= 1.9.9 =
* Fixed defer strategy causing script timing issues in editor
* Fixed Settings class reference in non-admin context
* Added robust Elementor hook registration to v2 and custom-gallery scripts
* Added built-in debug diagnostics tool (admin users only)

= 1.9.8 =
* NEW: Gallery analytics events (GA4/GTM integration)
* NEW: Double-tap inline zoom (Instagram-style)
* NEW: Adjacent slide preload for zero-delay transitions
* NEW: Dark mode support (prefers-color-scheme)

= 1.0.0 =
* Initial release

== Upgrade Notice ==

= 2.0.3 =
Thumbnail sizing fix. Recommended update.

== Privacy Policy ==

Jexx Product Gallery does not collect, store, or share any personal data. The plugin operates entirely within your WordPress installation.

== Credits ==

* Icons by [Lucide](https://lucide.dev/) - MIT License
* Built with love for the WooCommerce and Elementor communities
