<?php
/**
 * Enqueue scripts and styles.
 */
function my_theme_scripts() {
    // 1. Bootstrap CSS (The Base)
    wp_enqueue_style('bootstrap-css', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css', array(), '5.3.0');

    // 2. Global Variables (Depends on Bootstrap)
    wp_enqueue_style('theme-vars', get_template_directory_uri() . '/assets/css/variables.css', array('bootstrap-css'), '1.0.0');

    // 3. Your Main Custom CSS (Depends on Variables)
    // By making this dependent on 'theme-vars', WP ensures they load in the correct order.
    wp_enqueue_style('theme-style', get_template_directory_uri() . '/assets/css/main.css', array('theme-vars'), '1.0.0');

    // 4. Bootstrap JS (Bundle includes Popper.js)
    wp_enqueue_script('bootstrap-js', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js', array(), '5.3.0', true);

    // 5. Your Custom JS
    wp_enqueue_script('theme-js', get_template_directory_uri() . '/assets/js/main.js', array('bootstrap-js'), '1.0.0', true);
}
add_action('wp_enqueue_scripts', 'my_theme_scripts');