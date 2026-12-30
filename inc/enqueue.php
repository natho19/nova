<?php

function nv_load_scripts() {
    wp_register_style('nv_style', get_template_directory_uri() . '/assets/css/main.css', [], '1.0', 'all');

    wp_enqueue_style('nv_style');
}

add_action('wp_enqueue_scripts', 'nv_load_scripts');