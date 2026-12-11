<?php

/**
 * Plugin Name: Form Validation
 * Plugin URI:  https://shemantabhowmik.com
 * Description: A simple WordPress plugin for form validation.
 * Version: 1.0.0
 * Requires at least: 6.0
 * Requires PHP: 7.4
 * Author: Shemanta Bhowmik
 * Author URI: https://shemantabhowmik.com
 * License: GPL v2 or later
 * License URI: https://gnu.org
 * Text Domain: form-validation
 * Domain Path: /languages
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Enqueue plugin scripts and styles.
 */

function fv_enqueue_scripts() {
    
    // scripts
    wp_enqueue_style('fv-style', plugin_dir_url(__FILE__) . 'style.css');
    wp_enqueue_script('fv-script', plugin_dir_url(__FILE__) . 'scripts.js', array('jquery'), null, true);

    // Localize script to pass ajax URL
    wp_localize_script('fv-script', 'site_info', [

        'ajax_url'  => admin_url('admin-ajax.php'),
        'nonce'     => wp_create_nonce('fv_form_nonce')
    
    ]);

}

add_action('wp_enqueue_scripts', 'fv_enqueue_scripts');

/**
 * Shortcode to display the form.
 */
function fv_form_sc() {

    ob_start();
    include plugin_dir_path(__FILE__) . 'form.php';
    return ob_get_clean();

}

add_shortcode('fv_form', 'fv_form_sc');

/**
 * Handle ajax
 */

function fv_form_submit() {

    error_log(print_r($_REQUEST, true));

}

add_action('wp_ajax_fv_form_submit_handler', 'fv_form_submit');