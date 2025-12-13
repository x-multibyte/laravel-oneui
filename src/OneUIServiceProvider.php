<?php

namespace XMultibyte\OneUI;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class OneUIServiceProvider extends ServiceProvider
{
    /**
     * Package name
     */
    const PACKAGE_NAME = 'OneUI';
    
    /**
     * Package version
     */
    const VERSION = '1.0.0';
    
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/oneui.php', 'oneui');
        
        if ($this->app->runningInConsole()) {
            $this->commands([
                Commands\PublishCommand::class,
                Commands\ExampleCommand::class,
            ]);
        }
        
        # Bind oneui version to container
        $this->app->bind('oneui.version', fn( $app ): string => self::VERSION);
        $this->app->bind('oneui.package-name', fn( $app ): string => self::PACKAGE_NAME);
        
        # Register SideOverlay
        $this->app->singleton(SideOverlay::class, fn( $app ) => new SideOverlay);
        $this->app->alias(SideOverlay::class, 'oneui.side-overlay');
        
        # Register Sidebar
        $this->app->singleton(Sidebar::class, fn( $app ) => new Sidebar);
        $this->app->alias(Sidebar::class, 'oneui.sidebar');
        
        # Register Page Header
        $this->app->singleton(PageHeader::class, fn( $app ) => new PageHeader);
        $this->app->alias(PageHeader::class, 'oneui.page-header');
        
        # Register Page Footer
        $this->app->singleton(PageFooter::class, fn( $app ) => new PageFooter);
        $this->app->alias(PageFooter::class, 'oneui.page-footer');
        
        # Register Main Container
        $this->app->singleton(MainContainer::class, fn( $app ) => new MainContainer);
        $this->app->alias(MainContainer::class, 'oneui.main-container');
        
        # Register OneUI class
        $this->app->singleton(OneUI::class, fn( $app ) => new OneUI);
        $this->app->alias(OneUI::class, 'oneui');
    }
    
    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot(): void
    {
        // Load Views
        $this->loadViewsFrom(__DIR__ . '/../resources/views', oneui()->prefix());
        $this->loadSidebarConfigurations($this->app['oneui.sidebar']);
        $this->loadPageHeaderConfigurations($this->app['oneui.page-header']);
        $this->loadSideOverlayConfigurations($this->app['oneui.side-overlay']);
        
        $this->registerComponents();
        $this->registerExampleRoutes();
        $this->registerPublishableResources();
    }
    
    /**
     * Register Blade Components
     *
     * @return void
     */
    protected function registerComponents(): void
    {
        Blade::componentNamespace('XMultibyte\OneUI\View\Components', 'oneui');
    }
    
    /**
     * Register example routes
     *
     * @return void
     */
    protected function registerExampleRoutes(): void
    {
        // Register example routes
        Route::group([
            'prefix' => 'oneui',
            'as'     => 'example.',
        ], function () {
            $this->loadRoutesFrom(__DIR__ . '/../routes/examples.php');
        });
    }
    
    /**
     * Configure the sidebar
     *
     * @param  \XMultibyte\OneUI\Sidebar  $sidebar
     *
     * @return void
     */
    protected function loadSidebarConfigurations( Sidebar $sidebar ): void
    {
        
        if ($sidebar::POSITION_RIGHT === config('oneui.sidebar.position')) {
            $sidebar->right();
        }
        
        if (config('oneui.sidebar.dark')) {
            $sidebar->dark();
        }
        
        if ($sidebar->isMiniModeEnabled() && $sidebar->isMiniNavEnabled() === false) {
            $sidebar->mini();
        }
        
        $sidebar->scrollable($sidebar->isScrollable())->overlayTransition($sidebar->isOverlayTransitionEnabled());
    }
    
    /**
     * Configure the page header
     *
     * @param  \XMultibyte\OneUI\PageHeader  $pageHeader
     *
     * @return void
     */
    protected function loadPageHeaderConfigurations( PageHeader $pageHeader ): void
    {
        $pageHeader->dark($pageHeader->isDark())->fixed($pageHeader->isFixed());
    }
    
    protected function loadSideOverlayConfigurations( SideOverlay $sideOverlay ): void
    {
        $sideOverlay->hoverable($sideOverlay->isHoverable());
    }
    
    /**
     * Register publishable resources.
     *
     * @return void
     */
    protected function registerPublishableResources(): void
    {
        if ($this->app->runningInConsole()) {
            // Publish Config
            $this->publishes([
                __DIR__ . '/../config/oneui.php' => config_path('oneui.php'),
            ], 'oneui-config');
            
            // Publish Views (optional, if users want to override them)
            $this->publishes([
                __DIR__ . '/../resources/views' => resource_path('views/vendor/oneui'),
            ], 'oneui-views');
            
            // Publish Assets to public/assets (OneUI standard structure)
            $this->publishes([
                __DIR__ . '/../resources/assets/js'    => public_path('vendor/oneui/js'),
                __DIR__ . '/../resources/assets/css'   => public_path('vendor/oneui/css'),
                __DIR__ . '/../resources/assets/fonts' => public_path('vendor/oneui/fonts'),
                __DIR__ . '/../resources/assets/media' => public_path('vendor/oneui/media'),
            ], 'oneui-assets');
        }
    }
    
    
}
