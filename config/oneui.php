<?php

use XMultibyte\OneUI\Sidebar;

return [
    /*
    |--------------------------------------------------------------------------
    | Default Title
    |--------------------------------------------------------------------------
    |
    | Default title that will be applied once no title is provided.
    |
    */
    'title'       => 'OneUI',
    
    /*
    |--------------------------------------------------------------------------
    | Blade Component Prefix
    |--------------------------------------------------------------------------
    |
    | The prefix that will be applied to OneUI components.
    |
    */
    'prefix'      => 'oneui',
    
    /*
    |--------------------------------------------------------------------------
    | Assets Path
    |--------------------------------------------------------------------------
    |
    | The path to the assets folder.
    |
    */
    'assets_path' => 'vendor/oneui',
    
    /*
    |--------------------------------------------------------------------------
    | Page Headers
    |--------------------------------------------------------------------------
    |
    | The configuration for the page headers.
    |
    */
    'page-header' => [
        'dark'  => true,
        'fixed' => true,
    ],
    
    
    'side_overlay' => [
        'hoverable' => true,
    
    ],
    
    /*
    |--------------------------------------------------------------------------
    | Sidebar Configuration
    |--------------------------------------------------------------------------
    |
    | The configuration for the sidebar.
    |
    */
    'sidebar'      => [
        # position
        'position'           => Sidebar::DEFAULT_POSITION,
        
        # scrollable
        'scrollable'         => true,
        
        # overlay transition
        'overlay_transition' => true,
        
        # The default icon for sidebar items.
        'icon'               => '',
        
        # sidebar mini mode
        'mini'               => false,
        
        # Sidebar mini navigation and mini mode cannot be enabled at the same time.
        'mini_nav'           => false,
        
        # sidebar logo text
        'logo_text'          => 'OneUI',
        'logo_text_mini'     => '<i class="fa fa-circle-notch text-primary"></i>',
        'logo_url'           => '/example/dashboard',
        
        # sidebar dark mode
        'dark'               => true,
        # sidebar dark mode dropdown
        'dark_mode_dropdown' => true,
        # sidebar theme dropdown
        'theme_dropdown'     => true,
        
        # sidebar mini navigation items
        'mini_nav_items'     => [
            'main_nav' => [
                [
                    'icon' => 'si si-pie-chart',
                    'url'  => 'javascript:void(0)',
                ],
                [
                    'icon' => 'si si-briefcase',
                    'url'  => 'javascript:void(0)',
                ],
                [
                    'icon' => 'si si-users',
                    'url'  => 'javascript:void(0)',
                ],
            ],
            'user_nav' => [
                [
                    'icon' => 'si si-settings',
                    'url'  => '/example/settings',
                ],
                [
                    'icon' => 'si si-logout',
                    'url'  => '/example/logout',
                ],
            ],
        ],
    ],
];
