<?php
$global_sections = get_field('global_sections', 'option');
$review_section = $global_sections['review_section'] ?? null;
?>

<!-- Reviews Section -->
<section class="reviews-section">
    <div class="container-fluid g-0">

        <?php if (!empty($review_section['reviews_main_title'])): ?>
            <h2 class="expertise-title">
                <?php echo esc_html($review_section['reviews_main_title']); ?>
            </h2>
        <?php endif; ?>

        <div class="row g-4">
            <div class="col-12">
                <div class="review-slider">

                    <?php if (!empty($review_section['reviews'])): ?>
                        <?php foreach ($review_section['reviews'] as $review): ?>

                            <div class="review-card">

                                <?php if (!empty($review['reviews_title'])): ?>
                                    <h4 class="review-name">
                                        <?php echo esc_html($review['reviews_title']); ?>
                                    </h4>
                                <?php endif; ?>

                                <?php if (!empty($review['review_description'])): ?>
                                    <p class="review-text">
                                        <?php echo esc_html($review['review_description']); ?>
                                    </p>
                                <?php endif; ?>

                                <?php if (!empty($review['review_stars'])): ?>
                                    <div class="review-stars mb-0">
                                        <?php
                                        $stars = (int)$review['review_stars'];
                                        for ($i = 0; $i < 5; $i++): ?>
                                            <i class="bi <?php echo ($i < $stars) ? 'bi-star-fill' : 'bi-star'; ?>"></i>
                                        <?php endfor; ?>
                                    </div>
                                <?php endif; ?>

                            </div>

                        <?php endforeach; ?>
                    <?php endif; ?>

                </div>
            </div>
        </div>

    </div>
</section>