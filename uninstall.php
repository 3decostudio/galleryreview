<?php
/**
 * Uninstall Script
 *
 * Runs when the plugin is deleted. Removes all plugin data including:
 * - Plugin options
 * - Database tables
 * - Transients
 * - User meta
 *
 * @package Jexx_Product_Gallery
 * @since 1.0.0
 */

// Exit if uninstall not called from WordPress
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
    exit;
}

/**
 * Check if cleanup is enabled in settings
 */
$settings = get_option( 'jexx_product_gallery_settings', [] );
$cleanup_enabled = isset( $settings['advanced']['uninstall_cleanup'] ) ? $settings['advanced']['uninstall_cleanup'] : false;

// Only proceed with cleanup if enabled
if ( ! $cleanup_enabled ) {
    return;
}

/**
 * Delete plugin options
 */
function jexx_pg_delete_options() {
    global $wpdb;

    // Named options
    $options = [
        'jexx_product_gallery_settings',
        'jexx_product_gallery_version',
        'jexx_product_gallery_db_version',
        'jexx_product_gallery_first_install',
        'jexx_product_gallery_dismissed_notices',
    ];

    foreach ( $options as $option ) {
        delete_option( $option );
    }

    // Individual settings with jexx_pg_ prefix
    $wpdb->query(
        "DELETE FROM {$wpdb->options} 
         WHERE option_name LIKE 'jexx\_pg\_%'"
    );
}

/**
 * Delete custom database tables
 */
function jexx_pg_delete_tables() {
    global $wpdb;

    $tables = [
        $wpdb->prefix . 'jexx_pg_360_sequences',
    ];

    foreach ( $tables as $table ) {
        // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
        $wpdb->query( "DROP TABLE IF EXISTS {$table}" );
    }
}

/**
 * Delete transients
 */
function jexx_pg_delete_transients() {
    global $wpdb;

    // Delete all transients that start with jexx_pg_
    $wpdb->query(
        "DELETE FROM {$wpdb->options} 
         WHERE option_name LIKE '_transient_jexx_pg_%' 
         OR option_name LIKE '_transient_timeout_jexx_pg_%'"
    );

    // Delete site transients for multisite
    if ( is_multisite() ) {
        $wpdb->query(
            "DELETE FROM {$wpdb->sitemeta} 
             WHERE meta_key LIKE '_site_transient_jexx_pg_%' 
             OR meta_key LIKE '_site_transient_timeout_jexx_pg_%'"
        );
    }
}

/**
 * Delete user meta
 */
function jexx_pg_delete_user_meta() {
    global $wpdb;

    // Delete all user meta with jexx_pg_ prefix
    $wpdb->query(
        "DELETE FROM {$wpdb->usermeta} 
         WHERE meta_key LIKE 'jexx_pg_%'"
    );
}

/**
 * Delete post meta
 */
function jexx_pg_delete_post_meta() {
    global $wpdb;

    // List of meta keys to delete
    $meta_keys = [
        '_jexx_variation_gallery',
        '_jexx_360_images',
        '_jexx_360_settings',
        '_jexx_video_gallery',
        '_jexx_gallery_settings',
        '_jexx_hotspots',
        '_jexx_lifestyle_gallery',
        '_jexx_lifestyle_gallery_b',
        '_jexx_process_gallery',
        '_jexx_ab_config',
        '_jexx_product_video',
    ];

    foreach ( $meta_keys as $key ) {
        delete_post_meta_by_key( $key );
    }
}

/**
 * Delete term meta
 */
function jexx_pg_delete_term_meta() {
    global $wpdb;

    // Delete term meta with specific plugin prefix only
    $wpdb->query(
        "DELETE FROM {$wpdb->termmeta} 
         WHERE meta_key LIKE '_jexx_pg_%'
         OR meta_key IN ('_jexx_variation_gallery', '_jexx_360_images', '_jexx_360_settings', '_jexx_video_gallery', '_jexx_gallery_settings', '_jexx_hotspots')"
    );
}

/**
 * Clear any scheduled events
 */
function jexx_pg_clear_scheduled_events() {
    wp_clear_scheduled_hook( 'jexx_pg_cleanup_cache' );
    wp_clear_scheduled_hook( 'jexx_pg_analytics_cleanup' );
    wp_clear_scheduled_hook( 'jexx_pg_check_updates' );
}

/**
 * Delete uploaded files (optional - commented out by default)
 * Uncomment this function call if you want to delete uploaded gallery assets
 */
function jexx_pg_delete_uploads() {
    $upload_dir = wp_upload_dir();
    $jexx_dir = $upload_dir['basedir'] . '/jexx-product-gallery';

    if ( is_dir( $jexx_dir ) ) {
        jexx_pg_recursive_delete( $jexx_dir );
    }
}

/**
 * Recursively delete a directory
 *
 * @param string $dir Directory path to delete
 * @return bool
 */
function jexx_pg_recursive_delete( $dir ) {
    if ( ! is_dir( $dir ) ) {
        return false;
    }

    $files = array_diff( scandir( $dir ), [ '.', '..' ] );

    foreach ( $files as $file ) {
        $path = $dir . '/' . $file;
        if ( is_dir( $path ) ) {
            jexx_pg_recursive_delete( $path );
        } else {
            wp_delete_file( $path );
        }
    }

    return rmdir( $dir );
}

/**
 * Run cleanup functions
 */
jexx_pg_delete_options();
jexx_pg_delete_tables();
jexx_pg_delete_transients();
jexx_pg_delete_user_meta();
jexx_pg_delete_post_meta();
jexx_pg_delete_term_meta();
jexx_pg_clear_scheduled_events();

// Uncomment the following line to also delete uploaded files
// jexx_pg_delete_uploads();

/**
 * Clear any cached data
 */
wp_cache_flush();

/**
 * Log uninstall for debugging (optional)
 */
if ( defined( 'WP_DEBUG' ) && WP_DEBUG ) {
    error_log( 'Jexx Product Gallery: Plugin data cleaned up successfully.' );
}
