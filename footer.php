<!-- Footer -->
<footer>
    <div class="container">
        <div class="row g-4">

            <!-- Logo -->
            <div class="col-lg-3 col-md-6">
                <div class="navbar-brand mb-3">
                    <?php $logo = get_field('footer_logo', 'option'); ?>
                    <a href="<?php echo home_url(); ?>">
                        <?php if($logo): ?>
                            <img src="<?php echo esc_url($logo['url']); ?>" alt="">
                        <?php endif; ?>
                    </a>
                </div>
            </div>

            <!-- Menu 1 -->
            <div class="col-lg-2 col-md-6">
                <ul class="footer-links">
                    <?php
                    wp_nav_menu(array(
                        'theme_location' => 'footer_menu_1',
                        'container' => false,
                        'items_wrap' => '%3$s'
                    ));
                    ?>
                </ul>
            </div>

            <!-- Menu 2 -->
            <div class="col-lg-2 col-md-6">
                <ul class="footer-links">
                    <?php
                    wp_nav_menu(array(
                        'theme_location' => 'footer_menu_2',
                        'container' => false,
                        'items_wrap' => '%3$s'
                    ));
                    ?>
                </ul>
            </div>

              <!-- Menu 3 -->
            <div class="col-lg-2 col-md-6">
                <ul class="footer-links">
                    <?php
                    wp_nav_menu(array(
                        'theme_location' => 'footer_menu_3',
                        'container' => false,
                        'items_wrap' => '%3$s'
                    ));
                    ?>
                </ul>
            </div>


            <!-- Menu 3 + Contact -->
            <div class="col-lg-3 col-md-6">
                <ul class="footer-links">

                    <li>
                        <i class="bi bi-geo-alt me-2"></i>
                        <?php the_field('address', 'option'); ?>
                    </li>

                    <li>
                        <i class="bi bi-telephone me-2"></i>
                        <?php the_field('phone', 'option'); ?>
                    </li>

                    <li>
                        <i class="bi bi-envelope me-2"></i>
                        <?php the_field('email', 'option'); ?>
                    </li>

                    <li class="mt-3 social-flex">

                        <?php if(get_field('linkedin_url', 'option')): ?>
                            <a href="<?php the_field('linkedin_url', 'option'); ?>" class="text-info me-3">
                                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/linkedin.svg">
                            </a>
                        <?php endif; ?>

                        <?php if(get_field('facebook_url', 'option')): ?>
                            <a href="<?php the_field('facebook_url', 'option'); ?>" class="text-info me-3">
                                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/fb.svg">
                            </a>
                        <?php endif; ?>

                        <?php if(get_field('x_url', 'option')): ?>
                            <a href="<?php the_field('x_url', 'option'); ?>" class="text-info">
                                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/x.svg">
                            </a>
                        <?php endif; ?>

                        <?php $legal = get_field('legal_image', 'option'); ?>
                        <?php if($legal): ?>
                            <img src="<?php echo esc_url($legal['url']); ?>" alt="">
                        <?php endif; ?>

                    </li>

                </ul>
            </div>

        </div>

        <!-- Bottom -->
        <div class="footer-bottom">
            <p><?php the_field('copyright_text', 'option'); ?></p>
            <p><?php the_field('footer_bottom_links', 'option'); ?></p>
        </div>

    </div>
</footer>


<?php wp_footer(); ?>
</body>
</html>
