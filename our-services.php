<?php
/* Template Name: Our Services Page */
get_header();
?>
  <?php 
$services_section = get_field('services_section');

if( $services_section ): 
    $section_title = $services_section['expertise_title'];
    $expertise_items = $services_section['expertise_items'];
?>

<!-- Expertise Section -->
<section class="expertise-section" id="expertise">
    <div class="container">
        
        <?php if( $section_title ): ?>
            <h2 class="expertise-title">
                <?php echo esc_html($section_title); ?>
            </h2>
        <?php endif; ?>

        <div class="row g-4">

            <?php if( $expertise_items ): ?>
                <?php foreach( $expertise_items as $item ): 
                    
                    $title = $item['expertise_title'];
                    $desc  = $item['expertise_description'];
                    $link  = $item['read_more_button'];
                ?>
                
                <div class="col-lg-4 col-md-6">
                    <div class="expertise-card">
                        
                        <?php if( $title ): ?>
                            <h3><?php echo esc_html($title); ?></h3>
                        <?php endif; ?>

                        <?php if( $desc ): ?>
                            <p><?php echo esc_html($desc); ?></p>
                        <?php endif; ?>

                        <?php if( $link ): ?>
                            <a href="<?php echo esc_url($link['url']); ?>" 
                               class="expertise-link"
                               target="<?php echo esc_attr($link['target'] ? $link['target'] : '_self'); ?>">
                                <?php echo esc_html($link['title']); ?>
                                <i class="bi bi-arrow-right"></i>
                            </a>
                        <?php endif; ?>

                    </div>
                </div>

                <?php endforeach; ?>
            <?php endif; ?>

        </div>
    </div>
</section>

<?php endif; ?>
  
  <?php get_footer(); ?>