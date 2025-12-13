<?php

namespace XMultibyte\OneUI;

use Stringable;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Blade;
use Illuminate\Contracts\Support\Renderable;

class PageHeader extends OneUI implements Stringable, Renderable
{
    protected bool $dark  = false;
    protected bool $fixed = false;
    
    /**
     * Set the page header to dark mode.
     *
     * @param  bool  $enable
     *
     * @return static
     */
    public function dark( bool $enable = true ): static
    {
        $this->dark = $enable;
        
        return $this;
    }
    
    /**
     * Set the page header to fixed mode.
     *
     * @param  bool  $enable
     *
     * @return static
     */
    public function fixed( bool $enable = true ): static
    {
        $this->fixed = $enable;
        
        return $this;
    }
    
    /**
     * Get the page-header class.
     *
     * @return string
     */
    public function class(): string
    {
        return Str::of('')
                  ->when($this->dark, fn( Stringable $class ) => $class->append(' page-header-dark'))
                  ->when($this->fixed, fn( Stringable $class ) => $class->append(' page-header-fixed'));
    }
    
    /**
     * Determine if dark mode is enabled.
     *
     * @return bool
     */
    public function isDark(): bool
    {
        return config('oneui.page-header.dark', false);
    }
    
    /**
     * Determine if fixed mode is enabled.
     *
     * @return bool
     */
    public function isFixed(): bool
    {
        return config('oneui.page-header.fixed', false);
    }
    
    /**
     * Render the page header view.
     *
     * @return string
     */
    public function render(): string
    {
        return Blade::render('oneui::page-header', [
        
        ]);
    }
    
    /**
     * Render the page header view as a string.
     *
     * @return string
     */
    public function __toString(): string
    {
        return $this->render();
    }
}
