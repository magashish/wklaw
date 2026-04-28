<?php
/* Template Name: About Page */
get_header();
?>

<?php
/* =========================
   HERO SECTION
========================= */

$bg   = get_field('about_hero_background_image');
$title = get_field('about_hero_title');
$desc  = get_field('about_hero_description');
$btn1  = get_field('about_hero_our_services_button');
$btn2  = get_field('about_hero_contact_us_button');
?>

<section class="hero-section"
<?php if($bg): ?>
style="background-image: url('<?php echo esc_url($bg['url']); ?>');"
<?php endif; ?>
>
    <div class="container">
  <div class="about-us-box">

        <?php if($title): ?>
            <h1 class="hero-title">
                <?php echo esc_html($title); ?>
            </h1>
        <?php endif; ?>

        <?php if($desc): ?>
            <p class="hero-text text-start">
<?php echo wp_kses_post($desc); ?>
            </p>
        <?php endif; ?>

        <div class="d-flex gap-3 flex-wrap mt-4">
            <?php if($btn1): ?>
                <a href="<?php echo esc_url($btn1['url']); ?>"
                   class="btn btn-primary-custom"
                   target="<?php echo esc_attr($btn1['target'] ?: '_self'); ?>">
                   <?php echo esc_html($btn1['title']); ?>
                </a>
            <?php endif; ?>

            <?php if($btn2): ?>
                <a href="<?php echo esc_url($btn2['url']); ?>"
                   class="btn btn-secondary-custom"
                   target="<?php echo esc_attr($btn2['target'] ?: '_self'); ?>">
                   <?php echo esc_html($btn2['title']); ?>
                </a>
            <?php endif; ?>
        </div>
              </div>

    </div>
</section>


<?php
$why_title        = get_field('why_choose_title');
$why_desc         = get_field('why_choose_description');
$why_image        = get_field('why_choose_image');

$inside_title     = get_field('why_choose_insides_block_title');
$inside_desc      = get_field('why_choose_insides_block_description');

$short_desc1      = get_field('why_choose_insides_block_short_description');
$short_desc2      = get_field('why_choose_insides_block_short_description2');
$short_desc3      = get_field('why_choose_insides_block_short_description3');
$short_desc4      = get_field('why_choose_insides_block_short_description4');

$call_btn         = get_field('why_choose_call_now_button');
$email_btn        = get_field('why_choose_email_our_team_button');
?>

<section class="call-legal-team section-pad light-section">
    <div class="container narrow-container">
        <div class="row">

            <!-- LEFT SIDE -->
            <div class="col-lg-6 col-md-6 pe-xl-5">
                <?php if($why_title): ?>
                    <h2 class="head-xxl"><?php echo esc_html($why_title); ?></h2>
                <?php endif; ?>

                <div class="left-content mt-5">
                    <?php if($why_desc): ?>
                        <p><?php echo nl2br(esc_html($why_desc)); ?></p>
                    <?php endif; ?>

                    <?php if($inside_desc): ?>
                        <p class="mt-4"><?php echo nl2br(esc_html($inside_desc)); ?></p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- RIGHT SIDE -->
            <div class="col-lg-6 col-md-6">
                <div class="legal-team-form form-box rounded-5 position-relative">

                    <?php if($inside_title): ?>
                        <h2 class="head-xl"><?php echo esc_html($inside_title); ?></h2>
                    <?php endif; ?>

                    

                    <div class="content-with-image d-flex justify-content-center align-items-center mb-5">

                        <?php if($why_image): ?>
                            <div class="image-box">
                                <img src="<?php echo esc_url($why_image['url']); ?>"
                                     alt="<?php echo esc_attr($why_image['alt']); ?>">
                            </div>
                        <?php endif; ?>

                       

                    </div>

                     <div class="content-box">
                            <?php if($short_desc1): ?>
                                <h2 class="head-xl"><?php echo esc_html($short_desc1); ?></h2>
                            <?php endif; ?>

                            <?php if($short_desc2): ?>
                                <p><?php echo esc_html($short_desc2); ?></p>
                            <?php endif; ?>
                        </div>

                    <div class="call-legal-team-buttons d-flex gap-4">
                        <!-- <div class="d-flex gap-3 flex-wrap"> -->

                            <?php if($call_btn): ?>
                                <a href="<?php echo esc_url($call_btn['url']); ?>"
                                   target="<?php echo esc_attr($call_btn['target']); ?>"
                                   class="btn btn-primary-custom">
                                   <?php echo esc_html($call_btn['title']); ?>
                                </a>
                            <?php endif; ?>

                            <?php if($email_btn): ?>
                                <a href="<?php echo esc_url($email_btn['url']); ?>"
                                   target="<?php echo esc_attr($email_btn['target']); ?>"
                                   class="btn btn-secondary-custom">
                                   <?php echo esc_html($email_btn['title']); ?>
                                </a>
                            <?php endif; ?>

                        <!-- </div> -->
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>


<?php
/* =========================
   STATS SECTION
========================= */

$stats_bg = get_field('stats_section_background_image');
?>

<section class="stats-section py-5">
    <div class="container">

        <div class="row g-4 stats-padding"
        <?php if($stats_bg): ?>
        style="background-image:url('<?php echo esc_url($stats_bg['url']); ?>');"
        <?php endif; ?>>

            <?php if( have_rows('stat_') ): ?>
                <?php while( have_rows('stat_') ): the_row(); ?>
                    <div class="col-lg-4 col-md-6">
                        <div class="stat-card">
                            <p><?php the_sub_field('stat_description'); ?></p>
                            <p><?php the_sub_field('stat_short_description'); ?></p>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php endif; ?>

        </div>
    </div>
</section>

              
               <!-- About Section -->
    <?php 
$about_title = get_field('about_us_title');
$about_highlight_title = get_field('about_us_highlight_title');
$about_desc  = get_field('about_us_description');
?>

<!-- About Section -->
<section class="about-section" id="about">
    <div class="container narrow-container">
        <div class="row justify-content-center">
            <div class="col-lg-9 text-center">

              <?php if($about_title || $about_highlight_title): ?>
                    <h2 class="section-subtitle">
                    
                    
                        <?php echo esc_html($about_title); ?>
                        <?php if($about_highlight_title): ?>
                            <span><?php echo esc_html($about_highlight_title); ?></span>
                        <?php endif; ?>
                    </h2>
                <?php endif; ?>


                <?php if($about_desc): ?>
                    <p class="about-text">
                        <?php echo nl2br($about_desc); ?>
                    </p>
                <?php endif; ?>


            </div>
        </div>
    </div>
</section>


              

<?php
/* =========================
   LOGO SECTION
========================= */
?>

<!-- <section class="logo-section py-5">
    <div class="container">
        <div class="row align-items-center">

            <?php if( have_rows('logo_image') ): ?>
                <?php while( have_rows('logo_image') ): the_row();
                    $logo = get_sub_field('logo_images');
                ?>
                    <div class="col-6 col-md-2 text-center mb-4">
                        <img src="<?php echo esc_url($logo['url']); ?>" class="img-fluid" alt="">
                    </div>
                <?php endwhile; ?>
            <?php endif; ?>

        </div>
    </div>
</section> -->
<?php get_template_part('Sections/section', 'logos'); ?>

<section class="team-section" id="team">
    <div class="container">
<?php 
$global_sections = get_field('global_sections', 'option');

$team_section_data = $global_sections['team_section'] ?? [];

$team_title     = $team_section_data['team_section_title'] ?? '';
$team_highlight = $team_section_data['team_section_highlight_title'] ?? '';
?>

<?php if($team_title || $team_highlight): ?>
    <div class="row justify-content-center mb-5">
        <div class="col-lg-8 text-center">
            <h2 class="section-title">
                <?php echo esc_html($team_title); ?>
                <?php if($team_highlight): ?>
                    <span class="highlight">
                        <?php echo esc_html($team_highlight); ?>
                    </span>
                <?php endif; ?>
            </h2>
        </div>
    </div>
<?php endif; ?>  
        <?php
        $query = new WP_Query(array(
            'post_type'      => 'our-people',
            'posts_per_page' => -1,
            'post_status'    => 'publish',
        ));

        if ($query->have_posts()) :

            $count = 0;

            while ($query->have_posts()) :
                $query->the_post();
                $count++;

                $team_section = get_field('team_section');

                if (!$team_section) continue;

                $image        = $team_section['member_image'];
                $name         = $team_section['member_name'];
                $designation  = $team_section['member_designation'];
                $tagline      = $team_section['member_tagline'];
                $description  = $team_section['member_description'];
                $contact_btn  = $team_section['contact_button'];
                $linkedin     = $team_section['linkedin_link'];
                $founder         = $team_section['founder_&_ceo'];
                $team         = $team_section['team'];

        ?>

        <?php if($count == 1): ?>
        <!-- LARGE CARD -->
        <div class="row justify-content-center">
            <div class="col-md-7">
                <div class="team-card large-card">

                    <div class="team-top-bar">
                        <h4><?php echo esc_html($founder); ?></h4>
                        <span><?php echo esc_html($team); ?></span>
                    </div>

                    <div class="team-header">
                        <div class="member-img">
                            <?php if ($image): ?>
                                <img src="<?php echo esc_url($image['url']); ?>" alt="">
                            <?php endif; ?>
                        </div>

                        <div class="memner-info">
                            <h3><?php echo esc_html($name); ?></h3>
                            <p><?php echo esc_html($designation); ?></p>

                            <div class="member-contact">
                                <?php if ($contact_btn): ?>
                                    <a href="<?php echo esc_url($contact_btn['url']); ?>" class="btn btn-primary-custom">
                                        <?php echo esc_html($contact_btn['title']); ?>
                                    </a>
                                <?php endif; ?>

                                <?php if ($linkedin): ?>
                                    <a href="<?php echo esc_url($linkedin); ?>" class="linkedin">
                                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/linkedin.svg">
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <div class="member-content">
                        <h3><?php echo esc_html($tagline); ?></h3>
                        <p><?php echo esc_html(wp_trim_words($description, 20)); ?></p>
                        <a href="<?php the_permalink(); ?>">more
                            <svg width="30" height="30" viewBox="0 0 24 24" fill="none">
                            <path d="M6 9L12 15L18 9" stroke="#6ec1e4" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        </a>
                    </div>

                </div>
            </div>
        </div>

        
        </div>
    </div>
</section>
                                  
                                  
                                  
                                  
       <section class="team-small-section" id="team">
    <div class="container">
                                  
                                  <!-- START SMALL ROW -->
        <div class="row justify-content-center">

        <?php else: ?>
        <!-- SMALL CARDS -->
        <div class="col-lg-3 col-md-6">
            <div class="team-card small-card">

                <div class="team-header">
                    <div class="member-img">
                        <?php if ($image): ?>
                            <img src="<?php echo esc_url($image['url']); ?>" alt="">
                        <?php endif; ?>
                    </div>

                    <div class="memner-info">
                        <h3><?php echo esc_html($name); ?></h3>
                        <p><?php echo esc_html($designation); ?></p>

                        <div class="member-contact">
                            <?php if ($contact_btn): ?>
                                <a href="<?php echo esc_url($contact_btn['url']); ?>" class="btn btn-primary-custom">
                                    <?php echo esc_html($contact_btn['title']); ?>
                                </a>
                            <?php endif; ?>

                            <?php if ($linkedin): ?>
                                <a href="<?php echo esc_url($linkedin); ?>" class="linkedin">
                                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/linkedin.svg">
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="member-content">
                    <p><?php echo esc_html(wp_trim_words($description, 20)); ?></p>
                    <a href="<?php the_permalink(); ?>">more
                         <svg width="22" height="22" viewBox="0 0 24 24" fill="none">
                            <path d="M6 9L12 15L18 9" stroke="#6ec1e4" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </a>
                </div>

            </div>
        </div>

        <?php endif; ?>

        <?php
            endwhile;
            wp_reset_postdata();
        endif;
        ?>
          </div>
          </section>

          
          

<?php
/* =========================
   REVIEWS SECTION
========================= */
?>

<!-- <section class="reviews-section">
    <div class="container-fluid g-0">

        <?php if( get_field('reviews_main_title') ): ?>
            <h2 class="expertise-title">
                <?php echo esc_html( get_field('reviews_main_title') ); ?>
            </h2>
        <?php endif; ?>

        <div class="row g-4">
            <div class="col-12">
                <div class="review-slider">

                    <?php if( have_rows('reviews') ): ?>
                        <?php while( have_rows('reviews') ): the_row(); ?>

                            <div class="review-card">

                                <h4 class="review-name">
                                    <?php the_sub_field('reviews_title'); ?>
                                </h4>

                                <p class="review-text">
                                    <?php the_sub_field('review_description'); ?>
                                </p>

                                <div class="review-stars mb-0">
                                    <?php 
                                    $stars = get_sub_field('review_stars');
                                    $stars = (int) $stars;

                                    for($i = 1; $i <= 5; $i++): ?>
                                        <i class="bi <?php echo ($i <= $stars) ? 'bi-star-fill' : 'bi-star'; ?>"></i>
                                    <?php endfor; ?>
                                </div>

                            </div>

                        <?php endwhile; ?>
                    <?php endif; ?>

                </div>
            </div>
        </div>

    </div>
</section> -->
<?php get_template_part('Sections/section', 'review'); ?>


<?php 
$news_main_title = get_field('news_main_title');
?>

<!-- News Section -->
<section class="news-section" id="news">
    <div class="container">

        <?php if($news_main_title): ?>
            <h2 class="expertise-title"><?php echo esc_html($news_main_title); ?></h2>
        <?php endif; ?>

        <div class="row g-4">

            <?php
            $args = array(
                'post_type'      => 'post',
                'posts_per_page' => 3
            );

            $news_query = new WP_Query($args);

            if($news_query->have_posts()):
                while($news_query->have_posts()): $news_query->the_post();
            ?>

            <div class="col-lg-4 col-md-6">
                <div class="news-card">

                    <div class="news-image" 
                        style="background-image: url(<?php echo get_the_post_thumbnail_url(get_the_ID(),'full'); ?>);">
                    </div>

                    <div class="news-content">
                        <h3 class="news-title"><?php the_title(); ?></h3>

                        <p class="news-excerpt">
                            <?php echo wp_trim_words(get_the_excerpt(), 25); ?>
                        </p>

                        <div class="meta">
                            <span><?php echo get_the_date(); ?></span>
                            <span><?php the_category(', '); ?></span>
                        </div>
                    </div>

                </div>
            </div>

            <?php 
                endwhile;
                wp_reset_postdata();
            endif;
            ?>

        </div>
    </div>
</section>


<?php 
$cta_image       = get_field('cta_section_image');
$cta_desc        = get_field('cta_section_description');
$cta_call_btn    = get_field('cta_section_call_now_button');
$cta_email_btn   = get_field('cta_section_email_our_team_button');
?>

<!-- Final CTA Section -->
<!-- <section class="final-cta">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-12">
                
                <div class="final-cta-inner">
                    
                    <?php if($cta_image): ?>
                        <div class="final-cta-img">
                            <img src="<?php echo esc_url($cta_image['url']); ?>" 
                                 alt="<?php echo esc_attr($cta_image['alt']); ?>">
                        </div>
                    <?php endif; ?>

                    <div class="final-cta-content">

                        <?php if($cta_desc): ?>
                            <h2><?php echo esc_html($cta_desc); ?></h2>
                        <?php endif; ?>

                        <?php if($cta_call_btn): ?>
                            <a href="<?php echo esc_url($cta_call_btn['url']); ?>" 
                               target="<?php echo esc_attr($cta_call_btn['target']); ?>"
                               class="btn btn-primary-custom">
                                <?php echo esc_html($cta_call_btn['title']); ?>
                            </a>
                        <?php endif; ?>

                        <?php if($cta_email_btn): ?>
                            <a href="<?php echo esc_url($cta_email_btn['url']); ?>" 
                               target="<?php echo esc_attr($cta_email_btn['target']); ?>"
                               class="btn btn-primary-custom light-btn">
                                <?php echo esc_html($cta_email_btn['title']); ?>
                            </a>
                        <?php endif; ?>

                    </div>

                </div>

            </div>
        </div>
    </div>
</section> -->
<?php get_template_part('Sections/section', 'cta'); ?>

<?php get_footer(); ?>