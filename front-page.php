<?php get_header(); ?>

<!-- Hero Banner Section -->
<section class="hero-section bg-dark text-white position-relative">
    <div class="container-fluid p-0">
        <div class="row g-0 align-items-center position-relative">
            
            <div class="col-lg-6 p-5">
                <div class="hero-content ps-lg-5">
                    <h1 class="display-3 fw-bold mb-4"><?php the_field('hero_title'); ?></h1>
                    <p class="text-secondary mb-5"><?php the_field('hero_description'); ?></p>

                    <div class="d-flex flex-column flex-md-row gap-3 mb-5 align-items-stretch align-items-md-start">
    
                        <?php 
                        $light_btn = get_field('light_button');
                        if( $light_btn ): 
                            $link_url = $light_btn['url'];
                            $link_title = $light_btn['title'];
                            $link_target = $light_btn['target'] ? $light_btn['target'] : '_self';
                            ?>
                            <a href="<?php echo esc_url( $link_url ); ?>" 
                               target="<?php echo esc_attr( $link_target ); ?>" 
                               class="btn btn-outline-light px-4 py-3 text-center">
                                <?php echo esc_html( $link_title ); ?>
                            </a>
                        <?php endif; ?>

                        <?php 
                        $dark_btn = get_field('dark_button');
                        if( $dark_btn ): 
                            $link_url = $dark_btn['url'];
                            $link_title = $dark_btn['title'];
                            $link_target = $dark_btn['target'] ? $dark_btn['target'] : '_self';
                            ?>
                            <a href="<?php echo esc_url( $link_url ); ?>" 
                               target="<?php echo esc_attr( $link_target ); ?>" 
                               class="btn btn-primary px-4 py-3 text-center" 
                               style="background: var(--accent-purple); border:none;">
                                <?php echo esc_html( $link_title ); ?>
                            </a>
                        <?php endif; ?>

                    </div>

                    <div class="row g-3 d-flex">
                        <?php for ($i = 1; $i <= 3; $i++) : 
                            $num = get_field("stat_{$i}_number");
                            $label = get_field("stat_{$i}_label");
                            
                            if ($num) : ?>
                                <div class="col-md-4 d-flex">
                                    <div class="stat-card p-3 border border-secondary rounded-3 bg-dark w-100">
                                        <h3 class="fw-bold mb-0"><?php echo esc_html($num); ?></h3>
                                        <p class="text-secondary small mb-0"><?php echo esc_html($label); ?></p>
                                    </div>
                                </div>
                            <?php endif; 
                        endfor; ?>
                    </div>
                </div>
            </div>

            <?php 
            $badge_id = get_field('hero_badge_image'); 
            if( $badge_id ): ?>
                <div class="hero-badge-wrapper d-none d-lg-block">
                    <?php echo wp_get_attachment_image($badge_id, 'full', false, array('class' => 'hero-badge-img')); ?>
                </div>
            <?php endif; ?>

            <div class="col-lg-6">
                <?php $hero_img = get_field('hero_image'); ?>
                <img src="<?php echo esc_url(wp_get_attachment_image_url($hero_img, 'full')); ?>" class="img-fluid w-100 hero-main-img">
            </div>

        </div>
    </div>
</section>

<!-- Services Section -->
<section class="services-section py-4 bg-dark">
    <div class="container">
        <div class="row g-3">
            <?php for ($i = 1; $i <= 4; $i++) : 
                $icon = get_field("service_{$i}_icon");
                $title = get_field("service_{$i}_title");
                if ($title) : ?>
                <div class="col-md-6 col-lg-3">
                    <div class="service-card p-4 rounded-3 border border-secondary text-center position-relative">
                        <div class="card-arrow position-absolute top-0 end-0 p-3">
                            <img src="http://localhost/test-acf/wp-content/uploads/2026/02/Arrow.png" alt="arrow" width="30">
                        </div>
                        
                        <div class="service-icon-wrapper mb-3">
                            <?php echo wp_get_attachment_image($icon, 'thumbnail', false, array('class' => 'service-icon')); ?>
                        </div>

                        <h3 class="h6 fw-normal text-white mb-0"><?php echo esc_html($title); ?></h3>
                    </div>
                </div>
            <?php endif; endfor; ?>
        </div>
    </div>
</section>

<!-- Services Section -->
<section class="featured-properties py-5 bg-dark text-white">
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-end mb-5">
            <div class="section-title mb-4 mb-md-0">
                <img src="http://localhost/test-acf/wp-content/uploads/2026/02/section-stars.png" alt="stars" class="mb-2" width="50">
                <h2 class="display-5 fw-bold"><?php the_field('service_tab_title'); ?></h2>
                <p class="text-secondary m-0"><?php the_field('service_tab_description'); ?></p>
            </div>
            
            <?php 
                $services_button = get_field('service_tab_button');
                if( $services_button ): 
                    $link_url = $services_button['url'];
                    $link_title = $services_button['title'];
                    $link_target = $services_button['target'] ? $services_button['target'] : '_self';
            ?>
            <a href="<?php echo esc_url( $link_url ); ?>" target="<?php echo esc_attr( $link_target ); ?>" class="btn btn-outline-secondary text-white border-secondary px-4 py-2 w-auto text-center" >
                <?php echo esc_html( $link_title ); ?>
            </a>
            <?php endif; ?>
        </div>

        <div class="row g-4">
            <?php
            $args = array(
                'post_type' => 'properties',
                'posts_per_page' => 3,
            );
            $query = new WP_Query($args);

            if ($query->have_posts()) : while ($query->have_posts()) : $query->the_post(); ?>
                <div class="col-lg-4">
                    <div class="property-card p-4 rounded-4 border border-secondary bg-dark h-100">
                        <div class="property-thumb mb-4">
                            <?php the_post_thumbnail('large', ['class' => 'img-fluid rounded-3']); ?>
                        </div>

                        <h3 class="h4 fw-bold mb-2"><?php the_title(); ?></h3>
                        <p class="text-secondary small mb-4">
                            <?php echo wp_trim_words(get_the_excerpt(), 15); ?>
                            <a href="<?php the_permalink(); ?>" class="text-white text-decoration-underline">Read More</a>
                        </p>

                        <div class="d-flex flex-wrap gap-2 gap-md-3 mb-4">
                            <span class="badge bg-black border border-secondary p-2 fw-normal d-flex align-items-center">
                                <img src="http://localhost/test-acf/wp-content/uploads/2026/02/bedroom-icon.png" alt="Bath" width="18" height="18"> <?php the_field('property_bedrooms'); ?>-Bedroom
                            </span>
                            <span class="badge bg-black border border-secondary p-2 fw-normal d-flex align-items-center">
                                <img src="http://localhost/test-acf/wp-content/uploads/2026/02/bathroom-icon.png" alt="Bath" width="18" height="18"> <?php the_field('property_bathrooms'); ?>-Bathroom
                            </span>
                            <span class="badge bg-black border border-secondary p-2 fw-normal d-flex align-items-center">
                                <img src="http://localhost/test-acf/wp-content/uploads/2026/02/room-type-icon.png" height="18"> <?php the_field('property_type'); ?>
                            </span>
                        </div>

                        <div class="row align-items-center mt-auto pt-3 g-3">
                            <div class="col-6 col-md-5">
                                <p class="text-secondary small mb-0">Price</p>
                                <p class="h4 fw-bold mb-0">$<?php the_field('property_price'); ?></p>
                            </div>

                            <div class="col-12 col-md-7 text-md-end">
                                <a href="<?php the_permalink(); ?>" 
                                   class="btn btn-primary w-100 px-2 py-2" 
                                   style="background: var(--accent-purple); border:none;">
                                    View Property Details
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; wp_reset_postdata(); endif; ?>
            <div class="d-flex justify-content-between align-items-center mt-5 pt-4 border-top border-secondary">
            <div class="pagination-text">
                <span class="text-white">01</span> <span class="text-secondary">of 60</span>
            </div>
            <div class="slider-controls d-flex gap-3">
                <button class="btn btn-outline-secondary rounded-circle border-secondary p-3 arrow">
                    <img src="http://localhost/test-acf/wp-content/uploads/2026/02/left-arrow.png" width="20">
                </button>
                <button class="btn btn-outline-secondary rounded-circle border-secondary p-3 arrow">
                    <img src="http://localhost/test-acf/wp-content/uploads/2026/02/right-arrow.png" width="20">
                </button>
            </div>
        </div>
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section class="testimonials-section py-5 bg-dark text-white">
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-end mb-5">
            <div class="section-title mb-4 mb-md-0">
                <img src="http://localhost/test-acf/wp-content/uploads/2026/02/section-stars.png" alt="stars" class="mb-2" width="50">
                <h2 class="display-5 fw-bold"><?php the_field('testimonial_title'); ?></h2>
                <p class="text-secondary m-0"><?php the_field('testimonial_description'); ?></p>
            </div>
            
            <?php 
                $testimonial_button = get_field('testimonial_button');
                if( $testimonial_button ): 
                    $link_url = $testimonial_button['url'];
                    $link_title = $testimonial_button['title'];
                    $link_target = $testimonial_button['target'] ? $testimonial_button['target'] : '_self';
            ?>
            <a href="<?php echo esc_url( $link_url ); ?>" target="<?php echo esc_attr( $link_target ); ?>" class="btn btn-outline-secondary text-white border-secondary px-4 py-2 w-auto text-center" >
                <?php echo esc_html( $link_title ); ?>
            </a>
            <?php endif; ?>
        </div>

        <div class="row g-4">
            <?php
            $t_query = new WP_Query(array('post_type' => 'testimonials', 'posts_per_page' => 3));
            if ($t_query->have_posts()) : while ($t_query->have_posts()) : $t_query->the_post(); 
                $rating = get_field('testimonial_rating');
                $author = get_field('testimonial_author');
            ?>
                <div class="col-lg-4">
                    <div class="testimonial-card p-4 rounded-4 border border-secondary bg-dark h-100 d-flex flex-column">
                        <div class="stars mb-4">
                            <?php for($i=0; $i < $rating; $i++): ?>
                                <img src="http://localhost/test-acf/wp-content/uploads/2026/02/testimonial-star.png" 
                                alt="Star" 
                                width="40" 
                                height="40" 
                                class="star-icon">
                            <?php endfor; ?>
                        </div>

                        <h3 class="h5 fw-bold mb-3"><?php the_title(); ?></h3>
                        <div class="testimonial-text text-secondary mb-4">
                            <?php the_content(); ?>
                        </div>

                        <div class="mt-auto d-flex align-items-center gap-3">
                            <div class="client-photo">
                                <?php the_post_thumbnail('thumbnail', ['class' => 'rounded-circle', 'style' => 'width:50px; height:50px; object-fit:cover;']); ?>
                            </div>
                            <div>
                                <h4 class="h6 mb-0 text-white"><?php echo $author; ?></h4>
                                <small class="text-secondary"><?php the_field('client_location'); ?></small>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; wp_reset_postdata(); endif; ?>
        </div>

        <div class="d-flex justify-content-between align-items-center mt-5 pt-4 border-top border-secondary">
            <div class="pagination-text">
                <span class="text-white">01</span> <span class="text-secondary">of 10</span>
            </div>
            <div class="slider-controls d-flex gap-3">
                <button class="btn btn-outline-secondary rounded-circle border-secondary p-3 arrow">
                    <img src="http://localhost/test-acf/wp-content/uploads/2026/02/left-arrow.png" width="20">
                </button>
                <button class="btn btn-outline-secondary rounded-circle border-secondary p-3 arrow">
                    <img src="http://localhost/test-acf/wp-content/uploads/2026/02/right-arrow.png" width="20">
                </button>
            </div>
        </div>
    </div>
</section>

<!-- Frequently Asked Section -->
<section class="faq-section py-5 bg-dark text-white">
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-end mb-5">
            <div class="section-title mb-4 mb-md-0">
                <img src="http://localhost/test-acf/wp-content/uploads/2026/02/section-stars.png" alt="stars" class="mb-2" width="50">
                <h2 class="display-5 fw-bold"><?php the_field('faq_title'); ?></h2>
                <p class="text-secondary m-0"><?php the_field('faq_description'); ?></p>
            </div>
            <?php 
                $faq_button = get_field('faq_button');
                if( $testimonial_button ): 
                    $link_url = $faq_button['url'];
                    $link_title = $faq_button['title'];
                    $link_target = $faq_button['target'] ? $faq_button['target'] : '_self';
            ?>
            <a href="<?php echo esc_url( $link_url ); ?>" target="<?php echo esc_attr( $link_target ); ?>" class="btn btn-outline-secondary text-white border-secondary px-4 py-2 w-auto text-center" >
                <?php echo esc_html( $link_title ); ?>
            </a>
            <?php endif; ?>
        </div>

        <div class="row g-4">
            <?php for ($i = 1; $i <= 3; $i++) : 
                $question = get_field("faq_{$i}_question");
                $answer   = get_field("faq_{$i}_answer");
                if ($question) : ?>
                <div class="col-lg-4">
                    <div class="faq-card p-5 rounded-4 border border-secondary bg-dark h-100 d-flex flex-column">
                        <h3 class="h5 fw-bold mb-3 text-white"><?php echo esc_html($question); ?></h3>
                        <p class="text-secondary mb-4 flex-grow-1">
                            <?php echo esc_html($answer); ?>
                        </p>
                        <div class="mt-auto">
                            <a href="#" class="btn btn-outline-secondary px-4 py-3 text-white small">Read More</a>
                        </div>
                    </div>
                </div>
            <?php endif; endfor; ?>
        </div>

        <div class="d-flex justify-content-between align-items-center mt-5 pt-4 border-top border-secondary">
            <div class="pagination-text">
                <span class="text-white">01</span> <span class="text-secondary">of 10</span>
            </div>
            <div class="slider-controls d-flex gap-3">
                <button class="btn btn-outline-secondary rounded-circle border-secondary p-3 arrow">
                    <img src="http://localhost/test-acf/wp-content/uploads/2026/02/left-arrow.png" width="20">
                </button>
                <button class="btn btn-outline-secondary rounded-circle border-secondary p-3 arrow">
                    <img src="http://localhost/test-acf/wp-content/uploads/2026/02/right-arrow.png" width="20">
                </button>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<?php 
$cta_bg    = get_field('cta_bg_image');
$cta_title = get_field('cta_title');
$cta_desc  = get_field('cta_description');
$cta_text  = get_field('cta_btn_text');
$cta_link  = get_field('cta_btn_link');

if( $cta_title ): 
?>

<section class="cta-journey-section" style="background-image: url('<?php echo esc_url($cta_bg); ?>');">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-9">
                <h2 class="display-4 fw-bold text-white mb-3"><?php echo esc_html($cta_title); ?></h2>
                <p class="text-secondary mb-0 lead">
                    <?php echo esc_html($cta_desc); ?>
                </p>
            </div>
            <div class="col-lg-3 text-lg-end mt-4 mt-lg-0">
                <a href="<?php echo esc_url($cta_link); ?>" class="btn btn-primary cta-btn">
                    <?php echo esc_html($cta_text); ?>
                </a>
            </div>
        </div>
    </div>
</section>

<?php endif; ?>

<?php get_footer(); ?>