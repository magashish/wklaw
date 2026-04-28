<?php
$global_sections = get_field('global_sections', 'option');
$logo_section = $global_sections['logo_section'] ?? null;
$logo_images  = $logo_section['logo_images'] ?? [];
?>

<section class="logos-section">
    <div class="container">
        <div class="row align-items-center justify-content-around g-4">

            <?php if(!empty($logo_images)): ?>
                <?php foreach($logo_images as $logo):
                    $image = $logo['images'] ?? null;
                    if($image): ?>
                        <div class="col-6 col-md-2 text-center">
                            <div class="fw-bold text-dark" style="font-size: 1.5rem;">
                                <img src="<?php echo esc_url($image['url']); ?>" 
                                     alt="<?php echo esc_attr($image['alt']); ?>">
                            </div>
                        </div>
                    <?php endif;
                endforeach; ?>
            <?php endif; ?>

        </div>
    </div>
</section>