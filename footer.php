<!-- Footer -->
<footer>
    <div class="container">
        <div class="row g-4">

            <!-- Office Columns -->
            <?php if (have_rows('footer_offices', 'option')): ?>
                <?php while (have_rows('footer_offices', 'option')): the_row();
                    $office_name      = get_sub_field('office_name');
                    $office_address   = get_sub_field('office_address');
                    $office_phone     = get_sub_field('office_phone');
                    $office_email     = get_sub_field('office_email');
                    $directions_link  = get_sub_field('office_directions_link');
                ?>
                <div class="col-lg-2 col-md-6">
                    <div class="footer-office">

                        <h5 class="footer-office-name"><?php echo esc_html($office_name); ?></h5>

                        <ul class="footer-links">
                            <?php if ($office_address): ?>
                                <li>
                                    <i class="bi bi-geo-alt me-2"></i>
                                    <span><?php echo nl2br(esc_html($office_address)); ?></span>
                                </li>
                            <?php endif; ?>
                            <?php if ($office_phone): ?>
                                <li>
                                    <i class="bi bi-telephone me-2"></i>
                                    <a href="tel:<?php echo esc_attr(preg_replace('/\s+/', '', $office_phone)); ?>">
                                        <?php echo esc_html($office_phone); ?>
                                    </a>
                                </li>
                            <?php endif; ?>
                            <?php if ($office_email): ?>
                                <li>
                                    <i class="bi bi-envelope me-2"></i>
                                    <a href="mailto:<?php echo esc_attr($office_email); ?>">
                                        <?php echo esc_html($office_email); ?>
                                    </a>
                                </li>
                            <?php endif; ?>
                        </ul>

                        <?php if ($directions_link): ?>
                            <a href="<?php echo esc_url($directions_link['url']); ?>"
                               target="<?php echo esc_attr($directions_link['target'] ?: '_self'); ?>"
                               class="footer-directions-link">
                                <?php echo esc_html($directions_link['title']); ?>
                                <i class="bi bi-chevron-right"></i>
                            </a>
                        <?php endif; ?>

                    </div>
                </div>
                <?php endwhile; ?>
            <?php endif; ?>

            <!-- Logo + Socials -->
            <div class="col-lg-4 col-md-6">
                <div class="footer-brand">

                    <?php $logo = get_field('footer_logo', 'option'); ?>
                    <a href="<?php echo home_url(); ?>" class="footer-logo-link">
                        <?php if ($logo): ?>
                            <img src="<?php echo esc_url($logo['url']); ?>"
                                 alt="<?php echo esc_attr($logo['alt']); ?>">
                        <?php endif; ?>
                    </a>

                    <div class="footer-social">
                        <?php if (get_field('facebook_url', 'option')): ?>
                            <a href="<?php the_field('facebook_url', 'option'); ?>" class="social-link">
                                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/fb.svg" alt="Facebook">
                            </a>
                        <?php endif; ?>

                        <?php if (get_field('x_url', 'option')): ?>
                            <a href="<?php the_field('x_url', 'option'); ?>" class="social-link">
                                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/x.svg" alt="X">
                            </a>
                        <?php endif; ?>

                        <?php if (get_field('linkedin_url', 'option')): ?>
                            <a href="<?php the_field('linkedin_url', 'option'); ?>" class="social-link">
                                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/linkedin.svg" alt="LinkedIn">
                            </a>
                        <?php endif; ?>
                    </div>

                </div>
            </div>

        </div>

        <!-- Bottom Bar -->
        <div class="footer-bottom">
            <p><?php the_field('copyright_text', 'option'); ?></p>
            <p><?php the_field('footer_bottom_links', 'option'); ?></p>
        </div>

    </div>
</footer>


<?php wp_footer(); ?>
</body>
</html>
