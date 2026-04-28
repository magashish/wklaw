<?php
/* Template Name: Our People Page */
get_header();
?>


<?php
$hero = get_field('hero_section');

$bg        = $hero['hero_background_image'] ?? '';
$title     = $hero['hero_title'] ?? '';
$desc      = $hero['hero_description'] ?? '';
$btn1      = $hero['hero_our_services_button'] ?? '';
$btn2      = $hero['hero_contact_us_button'] ?? '';
?>


<section class="hero-section"
    style="background-image: url(<?php echo esc_url($bg['url'] ?? ''); ?>);">

    <div class="container">
        <div class="row">
            <div class="col-lg-6 hero-content">

                <h1 class="hero-title">
                    <?php echo esc_html($title); ?>
                </h1>

                <p class="hero-text">
                    <?php echo esc_html($desc); ?>
                </p>

                <div class="d-flex gap-3 flex-wrap">

                    <?php if ($btn1): ?>
                        <a href="<?php echo esc_url($btn1['url']); ?>"
                            class="btn btn-primary-custom"
                            target="<?php echo esc_attr($btn1['target']); ?>">
                            <?php echo esc_html($btn1['title']); ?>
                        </a>
                    <?php endif; ?>

                    <?php if ($btn2): ?>
                        <a href="<?php echo esc_url($btn2['url']); ?>"
                            class="btn btn-secondary-custom"
                            target="<?php echo esc_attr($btn2['target']); ?>">
                            <?php echo esc_html($btn2['title']); ?>
                        </a>
                    <?php endif; ?>

                </div>

            </div>
        </div>
    </div>
</section>


<?php get_template_part('Sections/section', 'logos'); ?>


<section class="team-section" id="team">
    <div class="container narrow-container">
        <div class="row justify-content-center">

        <?php
        $query = new WP_Query(array(
            'post_type'      => 'our-people',
            'posts_per_page' => 4,
            'post_status'    => 'publish'
        ));

        if ($query->have_posts()) :
            while ($query->have_posts()) :
                $query->the_post();

                $team_section = get_field('team_section');

                if ($team_section) :

                    $image        = $team_section['member_image'];
                    $name         = $team_section['member_name'];
                    $designation  = $team_section['member_designation'];
                    $tagline      = $team_section['member_tagline'];
                    $description  = $team_section['member_description'];
                    $contact_btn  = $team_section['contact_button'];
                    $linkedin     = $team_section['linkedin_link'];
        ?>

            <div class="col-lg-6 col-md-6 mb-4">
                <div class="team-card small-card">

                    <div class="team-header d-flex align-items-center">

                        <div class="member-img me-3">
                            <?php if ($image) : ?>
                                <img src="<?php echo esc_url($image['url']); ?>"
                                     alt="<?php echo esc_attr($image['alt']); ?>">
                            <?php endif; ?>
                        </div>

                        <div class="member-info">
                            <h3><?php echo esc_html($name); ?></h3>

                            <?php if ($designation) : ?>
                                <p><?php echo esc_html($designation); ?></p>
                            <?php endif; ?>

                            <div class="member-contact">
                                <?php if ($contact_btn) : ?>
                                    <a href="<?php echo esc_url($contact_btn['url']); ?>"
                                       class="btn btn-primary-custom">
                                        <?php echo esc_html($contact_btn['title']); ?>
                                    </a>
                                <?php endif; ?>

                                <?php if ($linkedin) : ?>
                                    <a href="<?php echo esc_url($linkedin); ?>" target="_blank">
                                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/linkedin.svg" alt="LinkedIn">
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>

                    </div>

                    <div class="member-content mt-3">
                        <?php echo esc_html($tagline); ?>
                        <br>
                        <a href="<?php the_permalink(); ?>">more
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none">
                            <path d="M6 9L12 15L18 9" stroke="#6ec1e4" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        </a>
                    </div>

                </div>
            </div>

        <?php
                endif;
            endwhile;
            wp_reset_postdata();
        endif;
        ?>

        </div>
    </div>
</section>

<?php get_template_part('Sections/section', 'review'); ?>
<?php get_template_part('Sections/section', 'cta'); ?>

<?php get_footer(); ?>