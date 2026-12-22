<?php

/*
 * Plugin Name:       TG Admin Panel
 * Plugin URI:        https://wordpress.org/plugins/tg-admin-panel/
 * Description:       A simple plugin that adds an admin panel to your WordPress site.
 * Version:           1.0.0
 * Requires at least: 5.2
 * Requires PHP:      7.2
 * Author:            Shemanta Bhowmik
 * Author URI:        https://shemantabhowmik.com/
 * License:           GPL v2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Update URI:        https://wordpress.org/plugins/tg-admin-panel/
 * Text Domain:       tg-admin-panel
 * Domain Path:       /languages
 */

defined( 'ABSPATH' ) || exit;

/**
 * Define plugin constants for versioning and paths
 */
function tg_admin_panel_constants() {
    define( 'TG_ADMIN_PANEL_VERSION', '1.0.0' );
    define( 'TG_ADMIN_PANEL_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
    define( 'TG_ADMIN_PANEL_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
}
tg_admin_panel_constants();

/**
 * Enqueue admin panel assets (CSS & JS) for the TG Admin Panel page
 */
function tg_enqueue_tg_admin_panel_assets( $hook ) {

    // Load assets only on the TG Admin Panel page
    if ( 'toplevel_page_tg-admin-panel' !== $hook ) {
        return;
    }

    wp_enqueue_style( 'tg-admin-panel-style', TG_ADMIN_PANEL_PLUGIN_URL . 'assets/css/style.css', array(), TG_ADMIN_PANEL_VERSION );
    wp_enqueue_script( 'tg-admin-panel-script', TG_ADMIN_PANEL_PLUGIN_URL . 'assets/js/script.js', array( 'jquery' ), TG_ADMIN_PANEL_VERSION, true );

}
add_action( 'admin_enqueue_scripts', 'tg_enqueue_tg_admin_panel_assets' );

/**
 * Add TG Admin Panel menu item to the WordPress admin dashboard
 */
function tg_admin_panel_menu() {
    add_menu_page(
        __( 'TG Admin Panel', 'tg-admin-panel' ),
        __( 'TG Admin Panel', 'tg-admin-panel' ),
        'manage_options',
        'tg-admin-panel',
        'tg_admin_panel_page',
        'dashicons-admin-settings',
        6
    );
}
add_action( 'admin_menu', 'tg_admin_panel_menu' );

/**
 * Render the TG Admin Panel page content
 */
function tg_admin_panel_page() {
    include_once plugin_dir_path( __FILE__ ) . 'includes/form.php';
}

function tg_admin_panel_handle_form_submission() {
    
    // nonce verification for security
    if ( ! wp_verify_nonce( $_REQUEST['tg_user_profile_nonce'], 'tg_user_profile_action' ) ) {
        wp_die( __( 'Nonce verification failed. Please try again.', 'tg-admin-panel' ) );
    }
    
    // input validation
    if ( ! is_string( $_REQUEST['tg_full_name'] ?? '' ) ) {
        wp_safe_redirect( admin_url( 'admin.php?page=tg-admin-panel&status=invalid-name' ) );
    }

    if ( ! is_email( $_REQUEST['tg_email'] ?? '' ) ) {
        wp_safe_redirect( admin_url( 'admin.php?page=tg-admin-panel&status=invalid-email' ) );
    }

    if ( isset( $_REQUEST['tg_password'] ) && ! empty( $_REQUEST['tg_password'] ) && strlen( $_REQUEST['tg_password'] ) < 8 ) {
        wp_safe_redirect( admin_url( 'admin.php?page=tg-admin-panel&status=invalid-password' ) );
    }

    if ( ! in_array( $_REQUEST['tg_user_role'] ?? '', array( 'subscriber', 'editor' ), true ) ) {
        wp_safe_redirect( admin_url( 'admin.php?page=tg-admin-panel&status=invalid-role' ) );
    }

    if ( ! isset( $_REQUEST['tg_email_notifications'] ) ) {
        $_REQUEST['tg_email_notifications'] = 0;
    }

    if ( ! current_user_can( 'manage_options' ) ) {
        wp_safe_redirect( admin_url( 'admin.php?page=tg-admin-panel&status=permission-denied' ) );
    }

    if ( ! isset( $_REQUEST['tg_bio'] ) ) {
        $_REQUEST['tg_bio'] = '';
    }

    // sanitize and save the options
    $tg_sanitize = [];
    $tg_sanitize['tg_full_name'] = sanitize_text_field( $_REQUEST['tg_full_name'] );
    $tg_sanitize['tg_email'] = sanitize_email( $_REQUEST['tg_email'] );
    $tg_sanitize['tg_password'] = sanitize_text_field( $_REQUEST['tg_password'] );
    $tg_sanitize['tg_user_role'] = sanitize_text_field( $_REQUEST['tg_user_role'] );
    $tg_sanitize['tg_email_notifications'] = sanitize_text_field( $_REQUEST['tg_email_notifications'] );
    $tg_sanitize['tg_bio'] = sanitize_textarea_field( $_REQUEST['tg_bio'] );

    update_option( 'tg_user_profile_options', $tg_sanitize );

    // Redirect back to the admin panel page with a success status
    wp_safe_redirect( admin_url( 'admin.php?page=tg-admin-panel&status=success' ) );

}
add_action( 'admin_post_tg_user_profile_update', 'tg_admin_panel_handle_form_submission' );