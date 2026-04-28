<?php
$global_sections = get_field('global_sections', 'option');
$cta_section = $global_sections['cta_section'] ?? null;

if ($cta_section):

$cta_image = $cta_section['cta_section_image'] ?? null;
$cta_description = $cta_section['cta_section_description'] ?? '';
$cta_call_now = $cta_section['cta_section_call_now_button'] ?? [];
$cta_email_team = $cta_section['cta_section_email_our_team_button'] ?? [];
?>

<section class="final-cta">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-12">
                <div class="final-cta-inner">

                    <div class="final-cta-img">
                        <?php if($cta_image): ?>
                            <img src="<?php echo esc_url($cta_image['url']); ?>" 
                                 alt="<?php echo esc_attr($cta_image['alt']); ?>">
                        <?php endif; ?>
                    </div>

                    <div class="final-cta-content">
                        <?php if($cta_description): ?>
                            <h2><?php echo esc_html($cta_description); ?></h2>
                        <?php endif; ?>

                        <?php if(!empty($cta_call_now['url'])): ?>
                            <a href="<?php echo esc_url($cta_call_now['url']); ?>" 
                               class="btn btn-primary-custom">
                               <?php echo esc_html($cta_call_now['title']); ?>
                            </a>
                        <?php endif; ?>

                        <?php if(!empty($cta_email_team['url'])): ?>
                            <a href="<?php echo esc_url($cta_email_team['url']); ?>" 
                               class="btn btn-primary-custom light-btn">
                               <?php echo esc_html($cta_email_team['title']); ?>
                            </a>
                        <?php endif; ?>

                    </div>

                </div>
            </div>
        </div>
    </div>
</section>

<?php endif; ?>