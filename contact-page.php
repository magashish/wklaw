<?php
/* Template Name: Contact Page */
get_header();

// Hero fields
$hero_bg        = get_field('contact_hero_bg_image');
$hero_title     = get_field('contact_hero_title');
$hero_subtitle  = get_field('contact_hero_subtitle');
$hero_desc      = get_field('contact_hero_description');
$hero_phone     = get_field('contact_hero_phone');
$hero_email     = get_field('contact_hero_email');
$hero_emergency = get_field('contact_hero_emergency_text');

// Offices section
$offices_title    = get_field('offices_section_title');
$offices_subtitle = get_field('offices_section_subtitle');

// Enquiry form section
$form_title     = get_field('enquiry_form_title');
$form_desc      = get_field('enquiry_form_description');
$form_shortcode = get_field('enquiry_form_shortcode');

// Why contact section
$why_title       = get_field('why_contact_title');
$urgent_cta_text = get_field('why_contact_urgent_text');
?>


<!-- Hero Section -->
<section class="contact-hero-section"
    <?php if ($hero_bg): ?>style="background-image: url('<?php echo esc_url($hero_bg['url']); ?>');"<?php endif; ?>>

    <div class="container">
        <div class="row">
            <div class="col-lg-7 col-12">

                <?php if ($hero_title): ?>
                    <h1 class="contact-hero-title"><?php echo esc_html($hero_title); ?></h1>
                <?php endif; ?>

                <?php if ($hero_subtitle): ?>
                    <p class="contact-hero-subtitle"><?php echo esc_html($hero_subtitle); ?></p>
                <?php endif; ?>

                <?php if ($hero_desc): ?>
                    <p class="contact-hero-desc"><?php echo esc_html($hero_desc); ?></p>
                <?php endif; ?>

                <div class="contact-hero-info">

                    <?php if ($hero_phone): ?>
                        <div class="hero-contact-item">
                            <i class="bi bi-telephone-fill"></i>
                            <a href="tel:<?php echo esc_attr(preg_replace('/\s+/', '', $hero_phone)); ?>">
                                <?php echo esc_html($hero_phone); ?>
                            </a>
                        </div>
                    <?php endif; ?>

                    <?php if ($hero_email): ?>
                        <div class="hero-contact-item">
                            <i class="bi bi-envelope-fill"></i>
                            <a href="mailto:<?php echo esc_attr($hero_email); ?>">
                                <?php echo esc_html($hero_email); ?>
                            </a>
                        </div>
                    <?php endif; ?>

                </div>

                <?php if ($hero_emergency): ?>
                    <div class="hero-emergency-badge">
                        <i class="bi bi-shield-check"></i>
                        <span><?php echo esc_html($hero_emergency); ?></span>
                    </div>
                <?php endif; ?>

            </div>
        </div>
    </div>
</section>


<!-- Our Offices Section -->
<section class="offices-section section-pad">
    <div class="container">

        <div class="offices-section-header text-center">
            <?php if ($offices_title): ?>
                <h2 class="section-heading"><?php echo esc_html($offices_title); ?></h2>
            <?php endif; ?>
            <?php if ($offices_subtitle): ?>
                <p class="section-subheading"><?php echo esc_html($offices_subtitle); ?></p>
            <?php endif; ?>
        </div>

        <div class="row g-4">
            <?php if (have_rows('office_cards')): ?>
                <?php while (have_rows('office_cards')): the_row();
                    $office_icon     = get_sub_field('office_icon_image');
                    $office_name     = get_sub_field('office_name');
                    $office_address  = get_sub_field('office_address');
                    $office_phone    = get_sub_field('office_phone');
                    $office_email    = get_sub_field('office_email');
                    $office_best_for = get_sub_field('office_best_for');
                    $directions_link = get_sub_field('office_directions_link');
                    $contact_link    = get_sub_field('office_contact_link');
                ?>
                <div class="col-lg-3 col-md-6">
                    <div class="office-card">

                        <?php if ($office_icon): ?>
                            <div class="office-icon-wrap">
                                <img src="<?php echo esc_url($office_icon['url']); ?>"
                                     alt="<?php echo esc_attr($office_icon['alt']); ?>">
                            </div>
                        <?php endif; ?>

                        <h3 class="office-name"><?php echo esc_html($office_name); ?></h3>

                        <ul class="office-info-list">
                            <?php if ($office_address): ?>
                                <li>
                                    <i class="bi bi-geo-alt"></i>
                                    <span><?php echo nl2br(esc_html($office_address)); ?></span>
                                </li>
                            <?php endif; ?>
                            <?php if ($office_phone): ?>
                                <li>
                                    <i class="bi bi-telephone"></i>
                                    <a href="tel:<?php echo esc_attr(preg_replace('/\s+/', '', $office_phone)); ?>">
                                        <?php echo esc_html($office_phone); ?>
                                    </a>
                                </li>
                            <?php endif; ?>
                            <?php if ($office_email): ?>
                                <li>
                                    <i class="bi bi-envelope"></i>
                                    <a href="mailto:<?php echo esc_attr($office_email); ?>">
                                        <?php echo esc_html($office_email); ?>
                                    </a>
                                </li>
                            <?php endif; ?>
                        </ul>

                        <?php if ($office_best_for): ?>
                            <div class="office-best-for">
                                <span class="best-for-label">Best for:</span>
                                <p><?php echo esc_html($office_best_for); ?></p>
                            </div>
                        <?php endif; ?>

                        <div class="office-card-buttons">
                            <?php if ($directions_link): ?>
                                <a href="<?php echo esc_url($directions_link['url']); ?>"
                                   target="<?php echo esc_attr($directions_link['target'] ?: '_self'); ?>"
                                   class="btn btn-outline-custom">
                                    <?php echo esc_html($directions_link['title']); ?>
                                </a>
                            <?php endif; ?>
                            <?php if ($contact_link): ?>
                                <a href="<?php echo esc_url($contact_link['url']); ?>"
                                   target="<?php echo esc_attr($contact_link['target'] ?: '_self'); ?>"
                                   class="btn btn-dark-custom">
                                    <?php echo esc_html($contact_link['title']); ?>
                                </a>
                            <?php endif; ?>
                        </div>

                    </div>
                </div>
                <?php endwhile; ?>
            <?php endif; ?>
        </div>

    </div>
</section>


<!-- Enquiry Form + Why Contact Section -->
<section class="enquiry-section section-pad">
    <div class="container">
        <div class="row g-5">

            <!-- Left: Form -->
            <div class="col-lg-7 col-12">

                <?php if ($form_title): ?>
                    <h2 class="enquiry-form-title"><?php echo esc_html($form_title); ?></h2>
                <?php endif; ?>

                <?php if ($form_desc): ?>
                    <p class="enquiry-form-desc"><?php echo esc_html($form_desc); ?></p>
                <?php endif; ?>

                <?php if ($form_shortcode): ?>
                    <?php echo do_shortcode($form_shortcode); ?>
                <?php endif; ?>

            </div>

            <!-- Right: Why Contact -->
            <div class="col-lg-5 col-12">
                <div class="why-contact-box">

                    <div class="why-contact-shield">
                        <i class="bi bi-shield-check"></i>
                    </div>

                    <?php if ($why_title): ?>
                        <h3 class="why-contact-title"><?php echo esc_html($why_title); ?></h3>
                    <?php endif; ?>

                    <?php if (have_rows('why_contact_reasons')): ?>
                        <?php while (have_rows('why_contact_reasons')): the_row();
                            $reason_icon  = get_sub_field('reason_icon_image');
                            $reason_title = get_sub_field('reason_title');
                            $reason_desc  = get_sub_field('reason_description');
                        ?>
                        <div class="why-reason-item">
                            <?php if ($reason_icon): ?>
                                <div class="reason-icon-wrap">
                                    <img src="<?php echo esc_url($reason_icon['url']); ?>"
                                         alt="<?php echo esc_attr($reason_icon['alt']); ?>">
                                </div>
                            <?php endif; ?>
                            <div class="reason-content">
                                <?php if ($reason_title): ?>
                                    <h4><?php echo esc_html($reason_title); ?></h4>
                                <?php endif; ?>
                                <?php if ($reason_desc): ?>
                                    <p><?php echo esc_html($reason_desc); ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endwhile; ?>
                    <?php endif; ?>

                    <?php if ($urgent_cta_text): ?>
                        <div class="urgent-cta-text">
                            <p><?php echo wp_kses_post($urgent_cta_text); ?></p>
                        </div>
                    <?php endif; ?>

                </div>
            </div>

        </div>
    </div>
</section>


<?php get_footer(); ?>
