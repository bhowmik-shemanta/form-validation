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

    // nonce verification
    if (!wp_verify_nonce($_REQUEST['nonce'], 'fv_form_nonce')) {
        wp_send_json_error('Invalid nonce');
    }

    // input validation

    parse_str($_REQUEST['form_data'], $form_data);

    if (!is_string($form_data['user_name'])) {
        wp_send_json_error('Name is required and must be a text.');
    }

    if (!is_email($form_data['user_email'])) {
        wp_send_json_error('Email is required and must be a valid email address.');
    }

    if (!is_numeric($form_data['user_age'])) {
        wp_send_json_error('Age is required and must be a positive number.');
    }

    if (!is_string($form_data['user_message'])) {
        wp_send_json_error('Message is required and must be a text.');
    }

    $sanitize = $form_data;
    $sanitize['user_name'] = sanitize_text_field($sanitize['user_name']);
    $sanitize['user_email'] = sanitize_email($sanitize['user_email']);
    $sanitize['user_age'] = intval($sanitize['user_age']);
    $sanitize['user_message'] = sanitize_textarea_field($sanitize['user_message']);

    // Save the sanitized data
    update_option('fv_form_submission_data', $sanitize);
    wp_send_json_success($sanitize);

}

add_action('wp_ajax_fv_form_submit_handler', 'fv_form_submit');