<?php

namespace XMultibyte\OneUI;

use Illuminate\View\View;
use Illuminate\Support\Str;
use Illuminate\View\Factory as ViewFactory;

class OneUI
{
    protected string $pageContainerClass = '';

    /**
     * Get the package version.
     *
     * @return string
     */
    public static function version(): string
    {
        return OneUIServiceProvider::VERSION;
    }
    
    /**
     * Get the sidebar instance.
     *
     * @return \XMultibyte\OneUI\Sidebar
     */
    public static function sidebar(): Sidebar
    {
        return app(Sidebar::class);
    }
    
    public static function sideOverlay(): SideOverlay
    {
        return app(SideOverlay::class);
    }
    
    /**
     * Get the page header instance.
     *
     * @return \XMultibyte\OneUI\PageHeader
     */
    public static function pageHeader(): PageHeader
    {
        return app(PageHeader::class);
    }
    
    public static function pageFooter(): PageFooter
    {
        return app(PageFooter::class);
    }
    
    public static function mainContainer(): MainContainer
    {
        return app(MainContainer::class);
    }
    
    /**
     * Get the view.
     *
     * @param  string  $view
     * @param  array   $data
     *
     * @return \Illuminate\View\View|ViewFactory
     */
    public static function view( string $view, array $data = [] ): View | ViewFactory
    {
        $view = str($view)->whenStartsWith(app('oneui')->prefix(), fn( $view ) => $view->replace(app('oneui')->prefix(), ''));
        $view = $view->prepend(app('oneui')->prefix() . '::')->value();
        
        return view($view, $data);
    }
    
    /**
     * Get the view prefix.
     *
     * @return string
     */
    public static function prefix(): string
    {
        return config('oneui.prefix', 'oneui');
    }
    
    /**
     * Get the assets path.
     *
     * @param  null | string  $path
     * @param  bool           $secure
     *
     * @return string
     */
    public function assets( null | string $path = null, bool $secure = false ): string
    {
        if (! empty($path)) {
            $path = str($path)->whenDoesntStartWith('/', fn( $path ) => $path->prepend('/'))->value();
        }
        
        return asset(config('oneui.assets_path', 'vendor/oneui') . $path, $secure);
    }
    
    /**
     * Set the page container class.
     **
     *
     * @return string
     */
    public function pageContainerClass(): string
    {
        $str = self::sidebar()->class();
        $str .= ' ' . self::pageHeader()->class();
        $str .= ' ' . self::sideOverlay()->class();
        $str .= ' ' . self::mainContainer()->class();
        
        $this->pageContainerClass = $str;
        
        return $this->pageContainerClass;
    }
}
