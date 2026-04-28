<?php
/* Template Name: Contact Page */
get_header();
?>


<!-- Contact Section -->
   <?php
$contact_title        = get_field('contact_title');
$contact_highlight    = get_field('contact_highlight_text');
$contact_map          = get_field('contact_map');
$contact_image        = get_field('contact_legal_image');
$contact_address      = get_field('contact_address');
$contact_phone        = get_field('contact_phone');
$contact_email        = get_field('contact_email');
$contact_form         = get_field('contact_form_shortcode');
$contact_directions   = get_field('contact_directions_link');
?>

<!-- Contact Section -->
<section class="contact-page-section section-pad">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12">
                <div class="contact-inner">
                    <div class="row">

                        <div class="col-12">
                            <h2>
                                <?php echo esc_html($contact_title); ?>
                                <span class="highlight">
                                    <?php echo esc_html($contact_highlight); ?>
                                </span>
                            </h2>
                        </div>

                        <!-- LEFT SIDE -->
                        <div class="col-md-5 col-12">
                            <div class="contact-left">

                                <div class="map">
                                    <?php echo $contact_map; ?>
                                </div>

                                <div class="contact-info">
                                    <div class="legal-img">
                                        <?php if($contact_image): ?>
                                            <img src="<?php echo esc_url($contact_image['url']); ?>" 
                                                 alt="<?php echo esc_attr($contact_image['alt']); ?>">
                                        <?php endif; ?>
                                    </div>

                                    <div class="contact-detail">
                                        <ul class="footer-links">
                                            <?php if($contact_address): ?>
                                                <li>
                                                    <i class="bi bi-geo-alt me-2"></i>
                                                    <?php echo esc_html($contact_address); ?>
                                                </li>
                                            <?php endif; ?>

                                            <?php if($contact_phone): ?>
                                                <li>
                                                    <i class="bi bi-telephone me-2"></i>
                                                    <?php echo esc_html($contact_phone); ?>
                                                </li>
                                            <?php endif; ?>

                                            <?php if($contact_email): ?>
                                                <li>
                                                    <i class="bi bi-envelope me-2"></i>
                                                    <?php echo esc_html($contact_email); ?>
                                                </li>
                                            <?php endif; ?>
                                        </ul>
                                    </div>

                                </div>

                            </div>
                        </div>

                        <!-- RIGHT SIDE -->
                        <div class="col-md-7 col-12">
                            <div class="contact-form">

                                <?php 
                                if($contact_form){
                                    echo do_shortcode($contact_form);
                                }
                                ?>

                                <?php if($contact_directions): ?>
                                    <a href="<?php echo esc_url($contact_directions['url']); ?>"
                                       target="<?php echo esc_attr($contact_directions['target']); ?>"
                                       class="btn btn-secondary-custom">
                                       <?php echo esc_html($contact_directions['title']); ?>
                                    </a>
                                <?php endif; ?>

                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</section>



<?php get_template_part('Sections/section', 'review'); ?>
<?php get_template_part('Sections/section', 'logos'); ?>
<?php get_template_part('Sections/section', 'cta'); ?>
<?php get_template_part('Sections/section', 'faq'); ?>


<?php get_footer(); ?>