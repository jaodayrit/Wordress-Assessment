<?php get_header(); ?>

<main id="main-content" class="py-5 mt-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                
                <?php if ( have_posts() ) : ?>
                    
                    <?php if ( is_home() && ! is_front_page() ) : ?>
                        <header>
                            <h1 class="page-title screen-reader-text text-white mb-4">
                                <?php single_post_title(); ?>
                            </h1>
                        </header>
                    <?php endif; ?>

                    <?php
                    /* Start the Loop */
                    while ( have_posts() ) : the_post(); ?>
                        
                        <article id="post-<?php the_ID(); ?>" <?php post_class('mb-5 text-white'); ?>>
                            <header class="entry-header">
                                <?php the_title( '<h2 class="entry-title h3"><a href="' . esc_url( get_permalink() ) . '" class="text-white text-decoration-none">', '</a></h2>' ); ?>
                            </header>

                            <div class="entry-content text-secondary mt-3">
                                <?php the_excerpt(); ?>
                            </div>
                        </article>

                    <?php endwhile; ?>

                    <div class="pagination-wrapper mt-4">
                        <?php the_posts_navigation(); ?>
                    </div>

                <?php else : ?>
                    
                    <section class="no-results not-found text-center text-white py-5">
                        <h1 class="page-title">Nothing Found</h1>
                        <p class="text-secondary">It seems we can't find what you're looking for.</p>
                    </section>

                <?php endif; ?>

            </div>
        </div>
    </div>
</main>

<?php get_footer(); ?>