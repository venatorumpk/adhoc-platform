<?php
declare(strict_types=1);

if (! defined('ABSPATH')) {
    exit;
}

add_action('wp_enqueue_scripts', function (): void {
    wp_enqueue_style(
        'adhoc-child-style',
        get_stylesheet_directory_uri() . '/assets/css/style.css',
        ['ct-main-styles'],
        '1.0.0'
    );
});
