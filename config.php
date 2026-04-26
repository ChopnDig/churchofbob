<?php
/**
 * Configuration File
 * 
 * All site-wide settings are defined here for easy maintenance.
 */

// Start session for any user-specific data
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Define root path if not already defined
if (!defined('ROOT_PATH')) {
    define('ROOT_PATH', __DIR__);
}

// Site configuration
$config = [
    'site' => [
        'name' => 'Church of Bob UK',
        'title' => 'Church of Bob UK - The Supreme Leader',
        'subtitle' => 'In Bob We Trust - Bob\'s Official Site',
        'tagline' => 'Embracing Pigeon Rule',
        'email' => 'churchofbobuk@atomicmail.io',
        'footer_message' => 'Have A Great Day Folks.',
        'language' => 'en',
        'charset' => 'UTF-8',
        'base_url' => '' // Set this to your domain if needed
    ],
    
    'appearance' => [
        'primary_color' => '#2c3e50',
        'secondary_color' => '#7f8c8d',
        'accent_color' => '#e74c3c',
        'light_color' => '#ecf0f1',
        'dark_color' => '#1a252f',
        'pigeon_color' => '#34495e'
    ],
    
    'content' => [
        'holy_bobble_pdf' => 'assets/the_holy_bobble.pdf'
    ],
    
    'gallery' => [
        'images' => [
            'bob-london.png' => 'London',
            'bob-dover.png' => 'Dover',
            'bob-sheerness.png' => 'Sheerness',
            'bob-glasgow.png' => 'Glasgow',
            'bob-leeds.png' => 'Leeds',
            'bob-cardiff.png' => 'Cardiff',
            'bob-birmingham.png' => 'Birmingham',
            'bob-belfast.png' => 'Belfast',
            'bob-channel-islands.png' => 'Channel Islands'
        ]
    ],
    
    'navigation' => [
        'items' => [
            ['slug' => 'index', 'label' => 'Home', 'icon' => '🏠'],
            ['slug' => 'about', 'label' => 'About Bob', 'icon' => '🕊️'],
            ['slug' => 'tenets', 'label' => 'Bobmandments', 'icon' => '📜'],
            ['slug' => 'gallery', 'label' => 'Bobstagram', 'icon' => '📸'],
            ['slug' => 'scriptures', 'label' => 'Holy Bobble', 'icon' => '📖']
        ]
    ]
];

// Asset paths
define('ASSETS_URL', 'assets');
define('CSS_PATH', ASSETS_URL . '/style.css');

// Get current page for active navigation
$current_page = basename($_SERVER['SCRIPT_NAME'], '.php');
?>