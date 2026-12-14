<?php

function theme_files()
{
    $dir = get_template_directory();
    $url = get_template_directory_uri();
    wp_enqueue_style('tnt', $url.'/css/tnt.css', [], filemtime($dir.'/css/tnt.css'));
    wp_enqueue_script('tnt', $url.'/js/tnt.js', [], filemtime($dir.'/js/tnt.js'), true);
    if (is_front_page() || is_page_template(['page-offer.php','page-studio.php']) || tnt_topic_archive() || is_singular('post')) return;

    wp_register_script('main-js', get_theme_file_uri('/js/main.min.js'), NULL, filemtime(get_template_directory() . '/js/main.min.js'), true);

    wp_register_style('main-styles', get_template_directory_uri() . '/css/all.min.css', NULL, filemtime(get_template_directory() . '/css/all.min.css'), 'all');

    //enqueue scripts
    wp_enqueue_script('main-js');

    //enqueue styles
    wp_enqueue_style('main-styles');


    wp_localize_script('main-js', 'tntdevsData', array(
        'root_url' => get_site_url(),
        'nonce' => wp_create_nonce('wp_rest')
    ));
}

add_action('wp_enqueue_scripts', 'theme_files');
