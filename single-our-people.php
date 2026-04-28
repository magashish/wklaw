<?php get_header(); ?>

<?php 
$team = get_field('team_section');

$image        = $team['member_image'] ?? '';
$name         = $team['member_name'] ?? '';
$designation  = $team['member_designation'] ?? '';
$tagline      = $team['member_tagline'] ?? '';
$description  = $team['member_description'] ?? '';
$contact_btn  = $team['contact_button'] ?? '';
$linkedin     = $team['linkedin_link'] ?? '';
$expertise    = $team['expertise_list'] ?? '';
?>

<section class="single-team team-section light-section" id="team">
    <div class="container narrow-container">
        <div class="row justify-content-center">

            <!-- LEFT SIDE -->
            <div class="col-md-4 col-12">

                <div class="member-img">
                    <?php if($image): ?>
                        <img src="<?php echo esc_url($image['url']); ?>" alt="">
                    <?php endif; ?>
                </div>

                <?php if($expertise): ?>
                    <h3>Expertise includes:</h3>
                    <ul class="list-arrow">
                        <?php foreach($expertise as $item): ?>
                            <li><?php echo esc_html($item['expertise_item']); ?></li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>

            </div>

            <!-- RIGHT SIDE -->
            <div class="col-md-8 col-12">
                <div class="memner-info single-member-info">

                    <h2><?php echo esc_html($name); ?></h2>
                    <h5><?php echo esc_html($designation); ?></h5>

                    <div class="member-contact">

                        <?php if($contact_btn): ?>
                            <a href="<?php echo esc_url($contact_btn['url']); ?>"
                               class="btn btn-primary-custom"
                               target="<?php echo esc_attr($contact_btn['target']); ?>">
                                <?php echo esc_html($contact_btn['title']); ?>
                            </a>
                        <?php endif; ?>

                        <?php if($linkedin): ?>
                            <a href="<?php echo esc_url($linkedin); ?>" class="linkedin">
                                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/linkedin.svg">
                            </a>
                        <?php endif; ?>

                    </div>

                    <h4><?php echo esc_html($tagline); ?></h4>

                    <?php if($description): ?>
                        <p><?php echo nl2br(esc_html($description)); ?></p>
                    <?php endif; ?>

                </div>
            </div>

        </div>
    </div>
</section>


<?php 
$recent = get_field('recent_cases');

$title  = $recent['cases_heading'] ?? '';
$list   = $recent['cases_list'] ?? '';
?>

<section class="recent-cases light-section section-pad">
    <div class="container narrow-container">
        <div class="row justify-content-center">
            <div class="col-12">
                <div class="recent-cases-inner">

                    <?php if($title): ?>
                        <h3><?php echo esc_html($title); ?></h3>
                    <?php endif; ?>

                    <?php if($list): ?>
                        <?php foreach($list as $case): ?>
                            <p><?php echo esc_html($case['case_item']); ?></p>
                        <?php endforeach; ?>
                    <?php endif; ?>

                </div>
            </div>
        </div>
    </div>
</section>

<?php get_template_part('Sections/section', 'logos'); ?>

<?php get_footer(); ?>