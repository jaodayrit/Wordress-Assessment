<?php // <--- THIS IS THE MAGIC TAG

/**
 * Theme Functions - The Controller
 */

// 1. Theme Setup (Menus, Thumbnails, Title Tags)
require get_template_directory() . '/inc/theme-setup.php';

// 2. Enqueue Scripts and Styles (Bootstrap & Custom)
require get_template_directory() . '/inc/enqueue.php';

// 3. ACF Customizations (JSON Sync & Options)
require get_template_directory() . '/inc/acf-setup.php';


// Register a Custom Post Type (Properties)
function register_properties_cpt() {
    $labels = array(
        'name' => 'Properties',
        'singular_name' => 'Property',
        'menu_name' => 'Properties',
        'add_new' => 'Add New Property',
    );

    $args = array(
        'labels' => $labels,
        'public' => true,
        'has_archive' => true,
        'menu_icon' => 'dashicons-admin-home', // Home icon
        'supports' => array('title', 'editor', 'thumbnail', 'excerpt'),
        'show_in_rest' => true, // Enables Gutenberg
    );
    register_post_type('properties', $args);
}
add_action('init', 'register_properties_cpt');

// Register a Custom Post Type (Testimonials)
function register_testimonials_cpt() {
    register_post_type('testimonials', array(
        'labels' => array(
            'name' => 'Testimonials',
            'singular_name' => 'Testimonial',
            'add_new' => 'Add New Testimonial',
        ),
        'public' => true,
        'menu_icon' => 'dashicons-testimonial',
        'supports' => array('title', 'editor', 'thumbnail'), // Title is the Heading, Editor is the content
        'show_in_rest' => true,
    ));
}
add_action('init', 'register_testimonials_cpt');