<?php
/* Template Name: Office Page */
get_header();

// Hero fields
$hero_bg         = get_field('office_hero_bg_image');
$hero_subtitle   = get_field('office_hero_subtitle');
$hero_desc       = get_field('office_hero_description');
$hero_phone      = get_field('office_hero_phone');
$hero_email      = get_field('office_hero_email');
$hero_emergency  = get_field('office_hero_emergency_text');

// Contact Details card
$office_address    = get_field('office_address');
$office_phone      = get_field('office_phone');
$office_email      = get_field('office_email');
$office_hours      = get_field('office_hours');
$office_emergency  = get_field('office_emergency_note');
$call_button       = get_field('office_call_button');
$email_button      = get_field('office_email_button');

// About Office card
$about_title       = get_field('about_office_title');
$about_desc        = get_field('about_office_description');
$services_heading  = get_field('office_services_heading');

// Find Us card
$map_embed         = get_field('office_map_embed');
$map_address       = get_field('office_map_address');
$directions_link   = get_field('office_directions_link');

// Enquiry form
$form_title        = get_field('enquiry_form_title');
$form_desc         = get_field('enquiry_form_description');
$form_shortcode    = get_field('enquiry_form_shortcode');

// Why choose section
$why_title         = get_field('why_choose_office_title');
$urgent_label      = get_field('urgent_box_label');
$urgent_phone      = get_field('urgent_box_phone');
$urgent_subtext    = get_field('urgent_box_subtext');
?>


<!-- Breadcrumb -->
<div class="office-breadcrumb">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="<?php echo home_url(); ?>">Home</a>
                </li>
                <li class="breadcrumb-item">
                    <a href="<?php echo home_url('/offices'); ?>">Offices</a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">
                    <?php the_title(); ?>
                </li>
            </ol>
        </nav>
    </div>
</div>


<!-- Hero Section -->
<section class="office-hero-section"
    <?php if ($hero_bg): ?>style="background-image: url('<?php echo esc_url($hero_bg['url']); ?>');"<?php endif; ?>>

    <div class="container">
        <div class="row">
            <div class="col-lg-7 col-12">

                <h1 class="office-hero-title"><?php the_title(); ?></h1>

                <?php if ($hero_subtitle): ?>
                    <p class="office-hero-subtitle"><?php echo esc_html($hero_subtitle); ?></p>
                <?php endif; ?>

                <?php if ($hero_desc): ?>
                    <p class="office-hero-desc"><?php echo esc_html($hero_desc); ?></p>
                <?php endif; ?>

                <div class="office-hero-info">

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


<!-- Three Info Cards: Contact Details | About Office | Find Us -->
<section class="office-info-section section-pad">
    <div class="container">
        <div class="row g-4">

            <!-- Contact Details -->
            <div class="col-lg-4 col-md-6">
                <div class="office-info-card">

                    <h3 class="office-card-heading">Contact Details</h3>

                    <ul class="office-detail-list">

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

                        <?php if ($office_hours): ?>
                            <li>
                                <i class="bi bi-clock"></i>
                                <span><?php echo nl2br(esc_html($office_hours)); ?></span>
                            </li>
                        <?php endif; ?>

                        <?php if ($office_emergency): ?>
                            <li>
                                <i class="bi bi-shield-check"></i>
                                <span><?php echo esc_html($office_emergency); ?></span>
                            </li>
                        <?php endif; ?>

                    </ul>

                    <div class="office-card-buttons">
                        <?php if ($call_button): ?>
                            <a href="<?php echo esc_url($call_button['url']); ?>"
                               target="<?php echo esc_attr($call_button['target'] ?: '_self'); ?>"
                               class="btn btn-primary-custom">
                                <?php echo esc_html($call_button['title']); ?>
                                <i class="bi bi-telephone-fill ms-1"></i>
                            </a>
                        <?php endif; ?>

                        <?php if ($email_button): ?>
                            <a href="<?php echo esc_url($email_button['url']); ?>"
                               target="<?php echo esc_attr($email_button['target'] ?: '_self'); ?>"
                               class="btn btn-outline-custom">
                                <?php echo esc_html($email_button['title']); ?>
                            </a>
                        <?php endif; ?>
                    </div>

                </div>
            </div>

            <!-- About This Office -->
            <div class="col-lg-4 col-md-6">
                <div class="office-info-card">

                    <?php if ($about_title): ?>
                        <h3 class="office-card-heading"><?php echo esc_html($about_title); ?></h3>
                    <?php endif; ?>

                    <?php if ($about_desc): ?>
                        <div class="office-about-desc">
                            <?php echo wp_kses_post($about_desc); ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($services_heading): ?>
                        <p class="office-services-heading">
                            <strong><?php echo esc_html($services_heading); ?></strong>
                        </p>
                    <?php endif; ?>

                    <?php if (have_rows('office_services_list')): ?>
                        <ul class="office-services-list">
                            <?php while (have_rows('office_services_list')): the_row();
                                $item = get_sub_field('service_item');
                            ?>
                            <li>
                                <i class="bi bi-check-circle-fill"></i>
                                <span><?php echo esc_html($item); ?></span>
                            </li>
                            <?php endwhile; ?>
                        </ul>
                    <?php endif; ?>

                </div>
            </div>

            <!-- Find Us -->
            <div class="col-lg-4 col-md-12">
                <div class="office-info-card">

                    <h3 class="office-card-heading">Find Us</h3>

                    <?php if ($map_embed): ?>
                        <div class="office-map-wrap">
                            <?php echo $map_embed; ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($map_address): ?>
                        <p class="office-map-address"><?php echo nl2br(esc_html($map_address)); ?></p>
                    <?php endif; ?>

                    <?php if ($directions_link): ?>
                        <a href="<?php echo esc_url($directions_link['url']); ?>"
                           target="<?php echo esc_attr($directions_link['target'] ?: '_self'); ?>"
                           class="office-directions-link">
                            <?php echo esc_html($directions_link['title']); ?>
                            <i class="bi bi-chevron-right"></i>
                        </a>
                    <?php endif; ?>

                </div>
            </div>

        </div>
    </div>
</section>


<!-- Enquiry Form + Why Choose This Office -->
<section class="office-enquiry-section section-pad">
    <div class="container">
        <div class="row g-5">

            <!-- Left: Enquiry Form -->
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

            <!-- Right: Why Choose -->
            <div class="col-lg-5 col-12">
                <div class="why-choose-office-box">

                    <?php if ($why_title): ?>
                        <h3 class="why-choose-title"><?php echo esc_html($why_title); ?></h3>
                    <?php endif; ?>

                    <?php if (have_rows('why_choose_reasons')): ?>
                        <?php while (have_rows('why_choose_reasons')): the_row();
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

                    <?php if ($urgent_label || $urgent_phone): ?>
                        <div class="office-urgent-box">
                            <div class="urgent-box-icon">
                                <i class="bi bi-telephone-fill"></i>
                            </div>
                            <div class="urgent-box-content">
                                <?php if ($urgent_label): ?>
                                    <p class="urgent-box-label"><?php echo esc_html($urgent_label); ?></p>
                                <?php endif; ?>
                                <?php if ($urgent_phone): ?>
                                    <a href="tel:<?php echo esc_attr(preg_replace('/\s+/', '', $urgent_phone)); ?>"
                                       class="urgent-box-phone">
                                        <?php echo esc_html($urgent_phone); ?>
                                    </a>
                                <?php endif; ?>
                                <?php if ($urgent_subtext): ?>
                                    <p class="urgent-box-subtext"><?php echo esc_html($urgent_subtext); ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                </div>
            </div>

        </div>
    </div>
</section>


<?php get_footer(); ?>
