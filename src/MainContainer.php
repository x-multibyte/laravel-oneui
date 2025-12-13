<?php

namespace XMultibyte\OneUI;

use Illuminate\Support\Facades\Blade;
use Illuminate\Contracts\Support\Renderable;

class MainContainer extends OneUI implements \Stringable, Renderable
{
    protected string $content = '';
    
    public function content( string $content ): self
    {
        $this->content = $content;
        
        return $this;
    }
    
    public function class(): string
    {
        return 'main-container';
    }
    
    public function render(): string
    {
        return Blade::render('oneui::components.main-container',
            [ 'content' => $this->content ]
        );
    }
    
    public function __toString(): string
    {
        return $this->render();
    }
}
