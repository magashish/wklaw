<?php
/* Template Name: Test News Page */
get_header();

/* Pagination Current Page */
$paged = (get_query_var('paged')) ? get_query_var('paged') : 1;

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
                'posts_per_page' => 9,
                'paged'          => $paged,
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
            ?>
        </div>

        <!-- ✅ Bootstrap Pagination -->
        <?php
        $pagination = paginate_links(array(
            'total'     => $news_query->max_num_pages,
            'current'   => $paged,
            'mid_size'  => 2,
            'prev_next' => false,
            'type'      => 'array',
        ));

        if ($pagination) :
        ?>
            <div class="row">
                <div class="col-12 mt-5">
                    <nav>
                        <ul class="pagination justify-content-center">

                            <?php foreach ($pagination as $page) : ?>
                                <li class="page-item <?php echo strpos($page, 'current') ? 'active' : ''; ?>">
                                    <?php echo str_replace('page-numbers', 'page-link', $page); ?>
                                </li>
                            <?php endforeach; ?>

                        </ul>
                    </nav>
                </div>
            </div>
        <?php
        endif;

        wp_reset_postdata();
        endif;
        ?>

    </div>
</section>

<?php get_footer(); ?>