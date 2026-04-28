<?php
$global = get_field('global_sections', 'option');

if ($global && isset($global['contact_map_section'])):

$section = $global['contact_map_section'];
?>

<section class="content-with-map-box">
    <div class="container">
        <div class="row">

            <div class="col-lg-6 col-md-6">

                <?php if(!empty($section['map_section_title'])): ?>
                    <h2 class="head-xxl">
                        <?php echo esc_html($section['map_section_title']); ?>
                    </h2>
                <?php endif; ?>

                <div class="left-content mt-3">
                    <?php if(!empty($section['map_section_description'])): ?>
                        <p>
                            <?php echo esc_html($section['map_section_description']); ?>
                        </p>
                    <?php endif; ?>
                </div>

            </div>

            <div class="col-lg-6 col-md-6">
                <div class="map-box">
                    <?php if(!empty($section['map_iframe'])): ?>
                        <?php echo $section['map_iframe']; ?>
                    <?php endif; ?>
                </div>
            </div>

        </div>

        <div class="content-box d-flex align-items-center justify-content-between mt-3">

            <div class="left-content">

                <?php if(!empty($section['offer_title'])): ?>
                    <h2 class="head-xxl">
                        <?php echo esc_html($section['offer_title']); ?>
                    </h2>
                <?php endif; ?>

                <?php if(!empty($section['offer_list'])): ?>
                    <ul>
                        <?php foreach($section['offer_list'] as $row): ?>
                            <li class="content-list">
                                <?php echo esc_html($row['offer_item']); ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>

            </div>

            <div class="tag-image">
                <?php if(!empty($section['offer_image'])): ?>
                    <img src="<?php echo esc_url($section['offer_image']['url']); ?>" 
                         alt="<?php echo esc_attr($section['offer_image']['alt']); ?>">
                <?php endif; ?>
            </div>

        </div>

        <div class="Address-bar">
            <ul class="address-details ps-0">

                <?php if(!empty($section['contact_email'])): ?>
                    <li class="mail">
                        <a href="mailto:<?php echo esc_attr($section['contact_email']); ?>">
                            <?php echo esc_html($section['contact_email']); ?>
                        </a>
                    </li>
                <?php endif; ?>

                <?php if(!empty($section['contact_phone'])): ?>
                    <li class="phone">
                        <a href="tel:<?php echo esc_attr($section['contact_phone']); ?>">
                            <?php echo esc_html($section['contact_phone']); ?>
                        </a>
                    </li>
                <?php endif; ?>

                <?php if(!empty($section['contact_address'])): ?>
                    <li class="location">
                        <a href="#">
                            <?php echo esc_html($section['contact_address']); ?>
                        </a>
                    </li>
                <?php endif; ?>

            </ul>
        </div>

    </div>
</section>

<?php endif; ?>