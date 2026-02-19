<?php
function my_custom_theme_setup() {
    // Adds <title> tag support automatically
    add_theme_support( 'title-tag' );

    // Enables Featured Images
    add_theme_support( 'post-thumbnails' );

    // Register Navigation Menus (Bootstrap ready)
    register_nav_menus( array(
        'primary' => __( 'Primary Menu', 'my-theme' ),
        'footer'  => __( 'Footer Menu', 'my-theme' ),
    ) );

    // Switch default core markup for search form, comment form, etc., to output valid HTML5.
    add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption' ) );
}
add_action( 'after_setup_theme', 'my_custom_theme_setup' );