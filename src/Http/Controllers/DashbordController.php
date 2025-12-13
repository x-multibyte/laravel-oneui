<?php

namespace XMultibyte\OneUI\Http\Controllers;


use XMultibyte\OneUI\OneUI;

class DashbordController
{
    public function index()
    {
        OneUI::sidebar()->items($this->sidebarItems());
        
        return view('oneui::examples.dashboard');
    }
    
    /**
     * Get the sidebar items.
     *
     * @return array
     */
    public function sidebarItems(): array
    {
        return [
            [
                'title' => 'Dashboard',
                'url'   => '/',
                'icon'  => 'si si-speedometer',
                'type'  => 'sidebar-item',
                'open'  => false,
                'items' => [],
            ],
            [
                'title' => 'Pages',
                'url'   => '/pages',
                'icon'  => 'si si-layers',
                'type'  => 'sidebar-item',
                'open'  => false,
                'items' => [
                    [
                        'title' => 'Login',
                        'url'   => '/example/pages/login',
                        'icon'  => null,
                        'type'  => 'sidebar-item',
                        'items' => [],
                    ],
                    [
                        'title' => 'Register',
                        'url'   => '/example/pages/register',
                        'icon'  => null,
                        'type'  => 'sidebar-item',
                        'items' => [],
                    ],
                ],
            ],
            [
                'title' => 'Page',
                'url'   => null,
                'icon'  => null,
                'type'  => 'sidebar-heading',
                'items' => [],
            ],
            [
                'title' => 'Elements',
                'url'   => '/elements',
                'icon'  => 'si si-badge',
                'type'  => 'sidebar-item',
                'open'  => true,
                'items' => [
                    [
                        'title' => 'Grid',
                        'url'   => '/elements/grid',
                        'icon'  => 'si si-grid',
                        'type'  => 'sidebar-item',
                        'items' => [],
                    ],
                    [
                        'title' => 'Typography',
                        'url'   => '/elements/typography',
                        'icon'  => 'fa fa-font',
                        'type'  => 'sidebar-item',
                        'items' => [],
                    ],
                    [
                        'title' => 'Icons',
                        'url'   => '/elements/icons',
                        'icon'  => 'si si-emoticon-smile',
                        'type'  => 'sidebar-item',
                        'items' => [],
                    ],
                    [
                        'title' => 'Buttons',
                        'url'   => '/elements/buttons',
                        'icon'  => 'fa fa-square-arrow-up-right',
                        'type'  => 'sidebar-item',
                        'items' => [],
                    ],
                ],
            ],
        ];
    }
}
