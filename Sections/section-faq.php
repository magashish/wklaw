<?php
$global_sections = get_field('global_sections', 'option');
$faq_group = $global_sections['faq_section'] ?? null;

$faq_heading = $faq_group['faq_heading'] ?? '';
$faqs = $faq_group['faq_sections'] ?? [];
?>

<section class="faq-section">
    <div class="container">

        <?php if($faq_heading): ?>
            <h2 class="expertise-title">
                <?php echo esc_html($faq_heading); ?>
            </h2>
        <?php endif; ?>

        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="accordion accordion-custom" id="faqAccordion">

                    <?php if(!empty($faqs)): 
                        $count = 1;
                        foreach($faqs as $faq):

                            $question = $faq['faq_questions'] ?? '';
                            $answer   = $faq['faq_answers'] ?? '';

                            $collapse_id = 'faq' . $count;
                            $show_class  = ($count == 1) ? 'show' : '';
                            $collapsed   = ($count == 1) ? '' : 'collapsed';
                    ?>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button <?php echo $collapsed; ?>" 
                                    type="button" 
                                    data-bs-toggle="collapse" 
                                    data-bs-target="#<?php echo $collapse_id; ?>">
                                <?php echo esc_html($question); ?>
                            </button>
                        </h2>
                        <div id="<?php echo $collapse_id; ?>" 
                             class="accordion-collapse collapse <?php echo $show_class; ?>" 
                             data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                <?php echo esc_html($answer); ?>
                            </div>
                        </div>
                    </div>

                    <?php $count++; endforeach; endif; ?>

                </div>
            </div>
        </div>
    </div>
</section>