<?php

function wilkstone_theme_assets() {

    // Bootstrap CSS
    wp_enqueue_style('bootstrap-css', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css');

    // Bootstrap Icons
    wp_enqueue_style('bootstrap-icons', 'https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css');

    // Slick CSS
    wp_enqueue_style('slick-css', 'https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css');

    wp_enqueue_style(
    'google-fonts',
    'https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&family=Crimson+Pro:wght@400;600;700&display=swap',
    array(),
    null
);

    // Main Theme CSS
    wp_enqueue_style('main-style', get_template_directory_uri() . '/assets/css/style.css');

    // jQuery
    wp_enqueue_script('jquery');

    // Slick JS
    wp_enqueue_script('slick-js', 'https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js', array('jquery'), null, true);

    // Bootstrap JS
    wp_enqueue_script('bootstrap-js', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js', array(), null, true);

    // Custom JS
    wp_enqueue_script('custom-js', get_template_directory_uri() . '/assets/js/custom.js', array('jquery'), null, true);


    }

add_action('wp_enqueue_scripts', 'wilkstone_theme_assets');


// Enable Featured Images
add_theme_support('post-thumbnails');

function register_custom_menu() {
    register_nav_menus(array(
        'primary_menu' => __('Primary Menu')
    ));
}
add_action('after_setup_theme', 'register_custom_menu');



function wilkstone_register_menus() {
    register_nav_menus(array(
        'footer_menu_1' => 'Footer Menu 1',
        'footer_menu_2' => 'Footer Menu 2',
        'footer_menu_3' => 'Footer Menu 3',
    ));
}
add_action('after_setup_theme', 'wilkstone_register_menus');

class Custom_Mega_Walker extends Walker_Nav_Menu {

    private $column_count = 0;
    private $items_per_column = 3; // 3 links per column

    function start_lvl(&$output, $depth = 0, $args = null) {
        if ($depth === 0) {
            $output .= '<div class="mega-dropdown"><div class="row">';
            $this->column_count = 0;
        }
    }

    function end_lvl(&$output, $depth = 0, $args = null) {
        if ($depth === 0) {
            $output .= '</div></div>';
        }
    }

    function start_el(&$output, $item, $depth = 0, $args = null, $id = 0) {

        if ($depth === 0) {
            $output .= '<li class="nav-item">';
            $output .= '<a class="nav-link" href="'. esc_url($item->url) .'">'. esc_html($item->title) .'</a>';
        }

        if ($depth === 1) {

            // Open new column every 3 items
            if ($this->column_count % $this->items_per_column == 0) {
                $output .= '<div class="col-lg-2 col-md-4 col-6">';
            }

            $output .= '<a href="'. esc_url($item->url) .'">'. esc_html($item->title) .'</a>';

            $this->column_count++;

            // Close column after 3 items
            if ($this->column_count % $this->items_per_column == 0) {
                $output .= '</div>';
            }
        }
    }

    function end_el(&$output, $item, $depth = 0, $args = null) {
        if ($depth === 0) {
            $output .= '</li>';
        }
    }
}