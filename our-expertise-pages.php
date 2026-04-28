    <?php
    /* Template Name: Our Expertise Pages */
    get_header();
    ?>




    <?php
    $hero = get_field('hero'); // get group field

    $title      = $hero['title'] ?? '';
    $btn1       = $hero['call_now_button'] ?? '';
    $btn2       = $hero['email_our_team_button'] ?? '';
    $bg_image   = $hero['background_image']['url'] ?? '';
    ?>

    <section class="hero-section" style="background-image: url('<?php echo esc_url($bg_image); ?>');">
        <div class="container">
            <div class="row justify-content-start">
                <div class="col-lg-6 hero-content">

                    <?php if ($title): ?>
                        <h1 class="hero-title">
                            <?php echo esc_html($title); ?>
                        </h1>
                    <?php endif; ?>

                    <div class="d-flex gap-3 flex-wrap">

                        <?php if ($btn1): ?>
                            <a href="<?php echo esc_url($btn1['url']); ?>"
                                target="<?php echo esc_attr($btn1['target']); ?>"
                                class="btn btn-primary-custom">
                                <?php echo esc_html($btn1['title']); ?>
                            </a>
                        <?php endif; ?>

                        <?php if ($btn2): ?>
                            <a href="<?php echo esc_url($btn2['url']); ?>"
                                target="<?php echo esc_attr($btn2['target']); ?>"
                                class="btn btn-secondary-custom">
                                <?php echo esc_html($btn2['title']); ?>
                            </a>
                        <?php endif; ?>

                    </div>

                </div>
            </div>
        </div>
    </section>


    <!-- Wilkstone law -->
    <?php
    $law = get_field('wilkstone_law');

    $title        = $law['title'] ?? '';
    $description  = $law['description'] ?? '';

    // <!-- About Section -->
    $about = get_field('about');
    $about_us_items = $about['about_us_items'] ?? '';

    // $inside_title = $law['inside_block_title'] ?? '';

    // $btn1         = $law['call_now_button'] ?? '';
    // $btn2         = $law['email_our_team'] ?? '';

    // $legal_title  = $law['call_our_legal_now_title'] ?? '';
    // $legal_items  = $law['call_our_legal_team_now_items'] ?? '';
    // $legal_image  = $law['call_our_legal_team_now_image']['url'] ?? '';
    ?>

    <section class="call-legal-team section-pad light-section">
        <div class="container narrow-container">
            <div class="row">

                <!-- LEFT SIDE -->
                <div class="col-lg-6 col-md-6">

                    <?php if ($title): ?>
                        <h2 class="head-xxl"><?php echo esc_html($title); ?></h2>
                    <?php endif; ?>

                    <div class="left-content mt-5">
                        <?php if ($description): ?>
                            <p><?php echo $description; ?></p>
                        <?php endif; ?>
                    </div>

                </div>

                <?php
                $wilkstone_law_sidebar = get_field('global_sections', 'option');
                $sidebar = $wilkstone_law_sidebar['wilkstone_law_sidebar'] ?? null;

                if ($sidebar) {
                    $inside_title = $sidebar['inside_block_title'] ?? '';
                    $btn1         = $sidebar['call_now_button'] ?? '';
                    $btn2         = $sidebar['email_our_team'] ?? '';
                    $legal_title  = $sidebar['call_our_legal_now_title'] ?? '';
                    $legal_items  = $sidebar['call_our_legal_team_now_items'] ?? '';
                    $legal_image  = $sidebar['call_our_legal_team_now_image']['url'] ?? '';
                }
                ?>
                <!-- RIGHT SIDE -->
                <div class="col-lg-6 col-md-6">
                    <div class="legal-team-form form-box rounded-5 position-relative">

                        <?php if ($inside_title): ?>
                            <h2 class="head-xl"><?php echo esc_html($inside_title); ?></h2>
                        <?php endif; ?>

                        <div class="call-legal-team-buttons d-flex gap-5">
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

                        <!-- Repeater Items -->
                        <?php if ($legal_title): ?>
                            <h2 class="head-xl mt-4"><?php echo esc_html($legal_title); ?></h2>
                        <?php endif; ?>

                        <?php if ($legal_items): ?>
                            <?php foreach ($legal_items as $item): ?>
                                <p><?php echo esc_html($item['call_our_legal_team_now_description']); ?></p>
                            <?php endforeach; ?>
                        <?php endif; ?>

                        <!-- Image -->
                        <?php if ($legal_image): ?>
                            <div class="content-with-image d-flex justify-content-end align-items-center">
                                <div class="image-box">
                                    <img src="<?php echo esc_url($legal_image); ?>" alt="">
                                </div>
                            </div>
                        <?php endif; ?>

                    </div>
                </div>
                <div class="col-lg-12 text-left">
                    <div class="left-content">
                        <?php if ($description_below_img): ?>
                            <p><?php echo $description_below_img; ?></p>
                        <?php endif; ?>
                    </div>
                </div>

                <?php if ($about_us_items): ?>
                    <div class="expertise-about-content">
                        <p><?php echo wp_kses_post($about_us_items); ?></p>
                    </div>
                <?php endif; ?>


                <div class="col-lg-12 text-left">

                    <?php
                    $about_group = get_field('about');
                    $call_now_button_about = $about_group['call_now_button'];
                    $email_our_team_about = $about_group['email_our_team'];
                    
                    if ($about_group && !empty($about_group['faq_list'])) :
                    ?>

                        <section class="faq-section1">
                            <div class="container">
                                <div class="accordion1" id="faqAccordion">

                                    <?php
                                    $i = 1;
                                    foreach ($about_group['faq_list'] as $faq) :

                                        $title = $faq['faq_list_question']; // just title
                                    ?>

                                        <div class="accordion-item1">
                                            <h4 class="accordion-header1" id="heading<?php echo $i; ?>" style="color:black;">
                                                <?php echo esc_html($title); ?>
                                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none">
                                                    <path d="M6 9L12 15L18 9" stroke="#6ec1e4" stroke-width="4" stroke-linecap="round" stroke-linejoin="round" />
                                                </svg>
                                            </h4>

                                            <div id="collapse<?php echo $i; ?>"
                                                class="accordion-collapse collapse"
                                                data-bs-parent="#faqAccordion">
                                            </div>
                                        </div>

                                    <?php
                                        $i++;
                                    endforeach;
                                    ?>

                                </div>
                            </div>
                        </section>

                    <?php endif; ?>
                    <!-- CTA Buttons -->
                    <div class="about-cta">

                        <?php if ($call_now_button_about): ?>
                            <a href="<?php echo esc_url($call_now_button_about['url']); ?>"
                                class="btn btn-primary-custom"
                                target="<?php echo esc_attr($call_now_button_about['target']); ?>">
                                <?php echo esc_html($call_now_button_about['title']); ?>
                            </a>
                        <?php endif; ?>

                        <?php if ($email_our_team_about): ?>
                            <a href="<?php echo esc_url($email_our_team_about['url']); ?>"
                                class="btn btn-secondary-custom"
                                target="<?php echo esc_attr($email_our_team_about['target']); ?>">
                                <?php echo esc_html($email_our_team_about['title']); ?>
                            </a>
                        <?php endif; ?>

                    </div>

                </div>



            </div>
        </div>
    </section>



    <?php get_template_part('Sections/section', 'review'); ?>
    <?php get_template_part('Sections/section', 'we_take_clients_section'); ?>
    <?php get_template_part('Sections/section', 'logos'); ?>
    <?php get_template_part('Sections/section', 'faq'); ?>

    <!-- News Section -->
    <section class="news-section" id="news">
        <div class="container">

            <?php  
                $news_main_title = $about = get_field('news')['title'];
            ?>

            <?php if ($news_main_title): ?>
                <h2 class="expertise-title"><?php echo esc_html($news_main_title); ?></h2>
            <?php endif; ?>

            <div class="row g-4">

                <?php
                $args = array(
                    'post_type'      => 'post',
                    'posts_per_page' => 3
                );

                $news_query = new WP_Query($args);

                if ($news_query->have_posts()):
                    while ($news_query->have_posts()): $news_query->the_post();
                ?>

                        <div class="col-lg-4 col-md-6">
                            <div class="news-card">

                                <div class="news-image"
                                    style="background-image: url(<?php echo get_the_post_thumbnail_url(get_the_ID(), 'full'); ?>);">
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
    <?php get_footer(); ?>