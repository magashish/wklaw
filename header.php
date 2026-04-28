<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php bloginfo('name'); ?></title>
<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>

    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom">
        <div class="container">
            <a class="navbar-brand" href="<?php echo site_url(); ?>">
                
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
    'menu_class'     => 'navbar-nav align-items-center',
    'walker'         => new Custom_Mega_Walker(),
));
                ?>

                <a href="<?php echo site_url('/contact'); ?>" class="btn btn-custom ms-3">
                Get in Touch
             </a>

                </div>


            
                </div>
    </nav> 

