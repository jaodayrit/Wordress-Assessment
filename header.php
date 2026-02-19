<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?> style="background-color: var(--dark-body); color: var(--text-white);">

<?php wp_body_open(); ?>

<?php 
    // Global Settings Page ID
    $settings_id = 19; 
    $announcement_text = get_field('announcement_text', $settings_id);
    $announcement_link = get_field('announcement_link', $settings_id);
    $bg_image = get_field('header_background_image', $settings_id);
?>

<header class="site-header">
    <?php if( $announcement_text ): ?>
        <div class="announcement-bar py-3 text-center border-bottom border-dark" 
             style="background-image: url('<?php echo $bg_image; ?>'); background-size: cover;">
            <p class="m-0 small text-white">
                ✨ <?php echo esc_html($announcement_text); ?> 
                <?php if( $announcement_link ): ?>
                    <a href="<?php echo esc_url($announcement_link); ?>" class="text-white text-decoration-underline ms-2">Learn More</a>
                <?php endif; ?>
            </p>
        </div>
    <?php endif; ?>

    <nav class="navbar navbar-expand-lg navbar-dark py-3 border-bottom border-dark">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center text-white" href="<?php echo esc_url( home_url( '/' ) ); ?>">
                <?php 
                $logo = get_field('header_logo', $settings_id); 
                if( $logo ): ?>
                    <?php echo wp_get_attachment_image($logo, 'full', false, array('class' => 'me-2', 'style' => 'width:34px; height:auto;')); ?>
                <?php else: ?>
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/logo.svg" alt="Estatein" width="160" height="48" class="me-2">
                <?php endif; ?>
            </a>

            <button class="navbar-toggler border-secondary" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse justify-content-center" id="mainNav">
                <?php
                wp_nav_menu( array(
                    'theme_location' => 'primary',
                    'container'      => false,
                    'menu_class'     => 'navbar-nav gap-lg-3', // Gap added for desktop spacing
                    'fallback_cb'    => '__return_false',
                    'items_wrap'     => '<ul id="%1$s" class="%2$s">%3$s</ul>',
                ) );
                ?>
                
                <div class="d-lg-none mt-3">
                    <a href="/contact" class="btn btn-outline-light w-100 py-2">
                        Contact Us
                    </a>
                </div>
            </div>

            <div class="d-none d-lg-block">
                <a href="/contact" class="btn btn-outline-light px-4 py-2 menu-custom-button">
                    Contact Us
                </a>
            </div>
        </div>
    </nav>
</header>