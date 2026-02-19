<?php $footer_id = 135; ?>

<footer class="site-footer bg-dark text-white pt-5 pb-3">
    <div class="container">
        <div class="row mb-5">
            <div class="col-lg-4 mb-4 mb-lg-0">
                <div class="footer-logo mb-4">
                    <?php $f_logo = get_field('footer_logo', $footer_id); ?>
                    <img src="<?php echo wp_get_attachment_image_url($f_logo, 'full'); ?>" alt="Logo" width="160">
                </div>
                
                <div class="newsletter-form-container">
                    <form class="custom-footer-form">
                        <div class="form-icon-left">
                            <img src="http://localhost/test-acf/wp-content/uploads/2026/02/enter-email.png" alt="email">
                        </div>

                        <input type="email" placeholder="Enter Your Email" class="custom-input">

                        <button type="submit" class="form-icon-right">
                            <img src="http://localhost/test-acf/wp-content/uploads/2026/02/Send.png" alt="send">
                        </button>
                    </form>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="row row-cols-2 row-cols-md-5">
                    <?php for ($i = 1; $i <= 5; $i++) : 
                        $title = get_field("col_{$i}_title", $footer_id);
                        $links_text = get_field("col_{$i}_links", $footer_id);
                        
                        if ($title) : ?>
                        <div class="col mb-5">
                            <h5 class="text-secondary small fw-bold mb-4"><?php echo esc_html($title); ?></h5>
                            <ul class="list-unstyled">
                                <?php 
                                if ($links_text) :
                                    // Split textarea by new lines
                                    $links_array = explode("\n", str_replace("\r", "", $links_text));
                                    foreach ($links_array as $link_line) : 
                                        if (trim($link_line)) : ?>
                                            <li class="mb-2">
                                                <a href="#" class="text-white text-decoration-none small opacity-75 hover-opacity-100">
                                                    <?php echo esc_html($link_line); ?>
                                                </a>
                                            </li>
                                        <?php endif;
                                    endforeach;
                                endif; ?>
                            </ul>
                        </div>
                    <?php endif; endfor; ?>
                </div>
            </div>
        </div>
    </div>
</footer>
<section class="site-footer bg-grey text-white pb-3">
    <div class="container">
        <div class="footer-bottom pt-4 d-flex flex-wrap justify-content-between align-items-center">
            <div class="copyright small text-secondary">
                @2023 Estatein. All Rights Reserved. <a href="#" class="ms-3 text-white text-decoration-none">Terms & Conditions</a>
            </div>
            
            <div class="social-icons d-flex gap-3">
                <?php 
                // Define the pairs: 'Icon ACF Field Name' => 'URL ACF Field Name'
                $social_mapping = [
                    'facebook_icon' => 'social_fb',
                    'linkedin_icon' => 'social_li',
                    'twiiter_icon'  => 'social_tw', // Note: matching your screenshot's typo 'twiiter'
                    'youtube_icon'  => 'social_yt'
                ];
                $socials = ['facebook' => 'social_fb', 'linkedin' => 'social_li', 'twitter' => 'social_tw', 'youtube' => 'social_yt'];
                foreach($social_mapping as $icon_field => $url_field): 
                    $icon_id = get_field($icon_field, $footer_id);
                    $link    = get_field($url_field, $footer_id);
                    if($link && $icon_id): ?>
                        <a href="<?php echo esc_url($link); ?>" class="social-circle border border-secondary rounded-circle d-flex align-items-center justify-content-center" style="width:40px; height:40px;">
                            <img src="<?php echo wp_get_attachment_image_url($icon_id, 'full'); ?>" 
                     alt="Social Icon" 
                     style="width:50px; height:50px; object-fit:contain;">
                        </a>
                <?php endif; endforeach; ?>
            </div>
        </div>
    </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>