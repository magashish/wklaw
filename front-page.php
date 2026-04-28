<?php get_header(); ?>

<!-- Navigation -->
    <!-- <nav class="navbar navbar-expand-lg navbar-dark navbar-custom">
        <div class="container">
            <a class="navbar-brand" href="/">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/logo.png">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
       <div class="collapse navbar-collapse justify-content-end" id="navbarNav">

                <?php
                wp_nav_menu(array(
                    'theme_location' => 'primary',
                    'container'      => false,
                    'menu_class'     => 'navbar-nav align-items-center mb-0',
                    'fallback_cb'    => false
                ));
                ?>

            <a href="<?php echo site_url('/contact'); ?>" class="btn btn-custom ms-3">
                Get in Touch
            </a>

        </div>


            
        </div>
    </nav> -->

    <!-- Hero Section -->
 <?php if( have_rows('hero_section') ): ?>
    
    <?php while( have_rows('hero_section') ): the_row(); 
        
        $image = get_sub_field('hero_image');
    ?>

    <section class="hero-section" 
        style="background-image: url('<?php echo $image['url']; ?>');">
        
        <div class="container">
            <div class="row justify-content-start">
                <div class="col-lg-6 hero-content">

                    <h1 class="hero-title">
                        <?php the_sub_field('hero_title'); ?>
                    </h1>

                    <p class="hero-text">
                        <?php the_sub_field('hero_description'); ?>
                    </p>

                    <div class="d-flex gap-3 flex-wrap">

<?php 
$link = get_sub_field('hero_free_consultation_button');

if( $link ): 
    $url = $link['url'];
    $title = $link['title'];
    $target = $link['target'] ? $link['target'] : '_self';
?>
    <a href="<?php echo esc_url($url); ?>" 
       target="<?php echo esc_attr($target); ?>" 
       class="btn btn-primary-custom">
        <?php echo esc_html($title); ?>
    </a>
<?php endif; ?>



                       <?php 
$link = get_sub_field('hero_read_more_button');

if( $link ): 
    $url = $link['url'];
    $title = $link['title'];
    $target = $link['target'] ? $link['target'] : '_self';
?>
    <a href="<?php echo esc_url($url); ?>" 
       target="<?php echo esc_attr($target); ?>" 
       class="btn btn-secondary-custom">
        <?php echo esc_html($title); ?>
    </a>
<?php endif; ?>


                    </div>

                </div>
            </div>
        </div>

    </section>

    <?php endwhile; ?>

<?php endif; ?>


<?php 
$bg = get_field('stat_section_background_image'); // optional, returns array or URL
$background_image = is_array($bg) ? $bg['url'] : $bg;
?>
<!-- Stats Section -->
<?php 
$bg = get_field('stat_section_background_image');
$background_image = '';

if( $bg ) {
    $background_image = is_array($bg) ? $bg['url'] : $bg;
}
?>

<section class="stats-section">
    <div class="container">
        <div class="row g-4 stats-padding"
            <?php if($background_image): ?> 
                style="background-image: url('<?php echo esc_url($background_image); ?>');"
            <?php endif; ?>>

            <?php if( have_rows('stat_section') ): ?>
                <?php while( have_rows('stat_section') ): the_row(); 
                    
                    $stat_description = get_sub_field('stat_description');
                    $stat_short_description = get_sub_field('stat_short_description');
                ?>
                    <div class="col-lg-4 col-md-6">
                        <div class="stat-card">
                            <?php if($stat_description): ?>
                                <p><?php echo esc_html($stat_description); ?></p>
                            <?php endif; ?>

                            <?php if($stat_short_description): ?>
                                <p><?php echo esc_html($stat_short_description); ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php endif; ?>

        </div>
    </div>
</section>





   <?php 
$logo = get_field('about_logo_image');
$subtitle = get_field('about_subtitle');
$title = get_field('about_title');
$description = get_field('about_description');
$button = get_field('learn_more_about_us_button');
?>

<section class="about-section" id="about">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9 text-center">

                <h2 class="section-title">
                    <?php if($logo): ?>
                        <img src="<?php echo esc_url($logo['url']); ?>" 
                             alt="<?php echo esc_attr($logo['alt']); ?>">
                    <?php endif; ?>
                </h2>

                <?php if($subtitle): ?>
                    <p class="section-subtitle">
                        <?php echo esc_html($subtitle); ?>
                    </p>
                <?php endif; ?>

                <?php if($description): ?>
                    <p class="about-text">
                        <?php echo nl2br(esc_html($description)); ?>
                    </p>
                <?php endif; ?>

                <?php if($button): ?>
                    <div class="about-cta">
                        <a href="<?php echo esc_url($button['url']); ?>"
                           target="<?php echo esc_attr($button['target'] ? $button['target'] : '_self'); ?>"
                           class="btn btn-primary-custom">
                            <?php echo esc_html($button['title']); ?>
                        </a>
                    </div>
                <?php endif; ?>

            </div>
        </div>
    </div>
</section>


    <!-- Logos Section -->
    <section class="logos-section">
    <div class="container">
        <div class="row align-items-center justify-content-around g-4">

            <?php if( have_rows('logos') ): ?>
                <?php while( have_rows('logos') ): the_row(); 
                    $logo = get_sub_field('logo_image');
                ?>

                <div class="col-6 col-md-2 text-center">
                    <div class="fw-bold text-dark" style="font-size: 1.5rem;">
                        <?php if($logo): ?>
                            <img src="<?php echo esc_url($logo['url']); ?>" 
                                 alt="<?php echo esc_attr($logo['alt']); ?>">
                        <?php endif; ?>
                    </div>
                </div>

                <?php endwhile; ?>
            <?php endif; ?>

        </div>
    </div>
</section>


    <!-- Expertise Section -->
    <?php 
$section_title = get_field('expertise_title');
?>

<section class="expertise-section" id="expertise">
    <div class="container">

        <h2 class="expertise-title">
            <?php 
            if($section_title){
                echo esc_html($section_title);
            } else {
                echo 'Our <span class="highlight">Expertise</span>';
            }
            ?>
        </h2>

        <div class="row g-4">

            <?php if( have_rows('expertise_items') ): ?>
                <?php while( have_rows('expertise_items') ): the_row(); 
                    
                    $title = get_sub_field('card_title');
                    $description = get_sub_field('card_description');
                    $link = get_sub_field('learn_more_link');
                ?>

                <div class="col-lg-4 col-md-6">
                    <div class="expertise-card">
					<div class="expertise-card-info">
                        <?php if($title): ?>
                            <div class="expertise-card-title">
                            <h3><?php echo esc_html($title); ?></h3>
                            </div>
                        <?php endif; ?>
					<div class="description-with-button-box">
                        <?php if($description): ?>
                            <div class="expertise-card-description">
                            <p><?php echo esc_html($description); ?></p>
                            
                        <?php endif; ?>

                        <?php if($link): ?>
                            <a href="<?php echo esc_url($link['url']); ?>" 
                               target="<?php echo esc_attr($link['target'] ? $link['target'] : '_self'); ?>" 
                               class="read-more-btn">
                                <?php echo esc_html($link['title']); ?> 
                                <!-- <i class="bi bi-arrow-right"></i> -->
                            </a>
                        <?php endif; ?>
                        </div>
                          </div>
                          </div>

                    </div>
                </div>

                <?php endwhile; ?>
            <?php endif; ?>

        </div>
    </div>
</section>


    <!-- CTA Banner -->
  <?php 
$cta_text = get_field('cta_banner_text');
$cta_button = get_field('cta_button');
?>

<section class="cta-banner">
    <div class="container">
        <div class="row align-items-center">

            <div class="col-lg-9">
                <p class="cta-banner-text">
                    <?php echo esc_html($cta_text); ?>
                </p>
            </div>

            <div class="col-lg-3 text-lg-center mt-3 mt-lg-0">
                <?php if($cta_button): ?>
                    <a href="<?php echo esc_url($cta_button['url']); ?>"
                       target="<?php echo esc_attr($cta_button['target'] ? $cta_button['target'] : '_self'); ?>"
                       class="btn btn-primary-custom">
                        <?php echo esc_html($cta_button['title']); ?>
                    </a>
                <?php endif; ?>
            </div>

        </div>
    </div>
</section>


<section class="team-section" id="team">
    <div class="container">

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
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none">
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
                         <svg width="18" height="18" viewBox="0 0 24 24" fill="none">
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
                              
                              
    <!-- Reviews Section -->
<section class="reviews-section">
    <div class="container-fluid g-0">
        <h2 class="expertise-title">Client Reviews</h2>
        <div class="row g-4">
            <div class="col-12">
                <div class="review-slider">

                    <?php if( have_rows('reviews') ): ?>
                        <?php while( have_rows('reviews') ): the_row(); 
                            $rating = get_sub_field('star_rating');
                        ?>

                        <div class="review-card">
                            <h4 class="review-name">
                                <?php the_sub_field('client_name'); ?>
                            </h4>
                            
                            <p class="review-text">
                                "<?php the_sub_field('review_text'); ?>"
                            </p>

                            <div class="review-stars mb-0">
                                <?php for($i = 1; $i <= 5; $i++): ?>
                                    <?php if($i <= $rating): ?>
                                        <i class="bi bi-star-fill"></i>
                                    <?php else: ?>
                                        <i class="bi bi-star"></i>
                                    <?php endif; ?>
                                <?php endfor; ?>
                            </div>
                        </div>

                        <?php endwhile; ?>
                    <?php endif; ?>

                </div>
            </div>
        </div>
        
    </div>
</section>


    <!-- News Section -->
<section class="news-section" id="news">
    <div class="container">
        <h2 class="expertise-title">News & Articles</h2>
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
                             style="background-image: url(<?php echo get_the_post_thumbnail_url(get_the_ID(), 'large'); ?>);">
                        </div>

                        <div class="news-content">
                            <h3 class="news-title">
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_title(); ?>
                                </a>
                            </h3>

                            <p class="news-excerpt">
                                <?php echo wp_trim_words(get_the_excerpt(), 25); ?>
                            </p>

                            <div class="meta">
                                <span><?php echo get_the_date('d/m/y'); ?></span>
                                <span>
                                    <?php 
                                    $category = get_the_category();
                                    if($category){
                                        echo esc_html($category[0]->name);
                                    }
                                    ?>
                                </span>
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


    <!-- FAQ Section -->
     <section class="faq-section">
    <div class="container">
        <h2 class="expertise-title">FAQs</h2>
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="accordion accordion-custom" id="faqAccordion">

                    <?php if( have_rows('faqs') ): ?>
                        <?php $i = 1; ?>
                        <?php while( have_rows('faqs') ): the_row(); ?>

                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button <?php if($i != 1) echo 'collapsed'; ?>" 
                                        type="button" 
                                        data-bs-toggle="collapse" 
                                        data-bs-target="#faq<?php echo $i; ?>">
                                    <?php the_sub_field('question'); ?>
                                </button>
                            </h2>

                            <div id="faq<?php echo $i; ?>" 
                                 class="accordion-collapse collapse <?php if($i == 1) echo 'show'; ?>" 
                                 data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    <?php the_sub_field('answer'); ?>
                                </div>
                            </div>
                        </div>

                        <?php $i++; ?>
                        <?php endwhile; ?>
                    <?php endif; ?>

                </div>
            </div>
        </div>
    </div>
</section>


<!-- Final CTA Section -->
<section class="final-cta">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-12">
                
                <div class="final-cta-inner">
                    
                    <div class="final-cta-img">
                        <?php 
                        $image = get_field('cta_image');
                        if($image): ?>
                            <img src="<?php echo esc_url($image['url']); ?>" 
                                 alt="<?php echo esc_attr($image['alt']); ?>">
                        <?php endif; ?>
                    </div>

                    <div class="final-cta-content">
                        <h2>
                            <?php the_field('cta_heading'); ?>
                        </h2>

                        <?php 
                        $btn1 = get_field('call_now_button');
                        if($btn1): ?>
                            <a href="<?php echo esc_url($btn1['url']); ?>" 
                               target="<?php echo esc_attr($btn1['target'] ? $btn1['target'] : '_self'); ?>" 
                               class="btn btn-primary-custom">
                                <?php echo esc_html($btn1['title']); ?>
                            </a>
                        <?php endif; ?>

                        <?php 
                        $btn2 = get_field('email_our_team_button');
                        if($btn2): ?>
                            <a href="<?php echo esc_url($btn2['url']); ?>" 
                               target="<?php echo esc_attr($btn2['target'] ? $btn2['target'] : '_self'); ?>" 
                               class="btn btn-primary-custom light-btn">
                                <?php echo esc_html($btn2['title']); ?>
                            </a>
                        <?php endif; ?>

                    </div>

                </div>

            </div>
        </div>
    </div>
</section>




    <!-- Bootstrap JS -->
    <!-- <script type="text/javascript" src="https://code.jquery.com/jquery-1.11.0.min.js"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        
        $('.review-slider').slick({
          dots: false,
          infinite: true,
          speed: 300,
          slidesToShow: 2,
          slidesToScroll: 1,
          arrows: false,
          responsive: [
            {
              breakpoint: 600,
              settings: {
                slidesToShow: 1,
                slidesToScroll: 1
              }
            }
          ]
        });

    </script> -->
    <!-- <script>
        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

    </script> -->
<?php get_footer(); ?>