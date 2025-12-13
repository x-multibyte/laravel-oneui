<?php

namespace XMultibyte\OneUI;

use Illuminate\Support\Str;
use Illuminate\Support\Stringable;
use Illuminate\Support\Facades\Blade;
use Illuminate\Contracts\Support\Renderable;

class SideOverlay extends OneUI implements \Stringable, Renderable
{
    protected bool $hoverable = false;
    
    /**
     * Set the side overlay to be hoverable.
     *
     * @return $this
     */
    public function hoverable( bool $enable = true ): static
    {
        $this->hoverable = $enable;
        
        return $this;
    }
    
    /**
     * Determine if the side overlay is hoverable.
     *
     * @return bool
     */
    public function isHoverable(): bool
    {
        return config('oneui.side_overlay.hoverable', false);
    }
    
    public function class(): string
    {
        return Str::of('')->when($this->hoverable, fn( Stringable $class ) => $class->append(' side-overlay-hover'))->value();
    }
    
    public function render(): string
    {
        return Blade::render('oneui::side-overlay');
    }
    
    /**
     * @inheritDoc
     */
    public function __toString(): string
    {
        return $this->render();
    }
}
