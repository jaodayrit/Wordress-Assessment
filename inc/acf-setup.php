<?php
// 1. Save ACF fields to JSON in the theme
add_filter('acf/settings/save_json', 'my_acf_json_save_point');
function my_acf_json_save_point( $path ) {
    return get_stylesheet_directory() . '/acf-json';
}

// 2. Load ACF fields from JSON in the theme
add_filter('acf/settings/load_json', 'my_acf_json_load_point');
function my_acf_json_load_point( $paths ) {
    unset($paths[0]); // stop loading from default
    $paths[] = get_stylesheet_directory() . '/acf-json';
    return $paths;
}

// 3. Hide ACF menu on Live site (Optional - for security)
// if ( !is_admin() || get_current_user_id() !== 1 ) { 
//     add_filter('acf/settings/show_admin', '__return_false');
// }

/**
 * ACF Setup & Options Page
 */

// 1. JSON Sync Logic (Keep your existing code here...)

// 2. Register Options Page properly
add_action('acf/init', 'my_register_options_page');
function my_register_options_page() {
    if( function_exists('acf_add_options_page') ) {
        acf_add_options_page(array(
            'page_title'    => 'Theme Settings',
            'menu_title'    => 'Theme Settings',
            'menu_slug'     => 'theme-general-settings',
            'capability'    => 'edit_posts',
            'redirect'      => false,
            'icon_url'      => 'dashicons-admin-generic', // Optional: adds an icon
        ));
    }
}