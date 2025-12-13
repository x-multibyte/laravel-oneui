<?php

namespace XMultibyte\OneUI;

use Illuminate\Support\Facades\Blade;
use Illuminate\Contracts\Support\Renderable;

class PageFooter extends OneUI implements Renderable, \Stringable
{
    public function getYear(): int
    {
        return date('Y');
    }
    
    protected function getUrl(): string
    {
        return 'https://github.com/x-multibyte/laravel-oneui';
    }
    
    /**
     * Render the footer.
     *
     * @return string
     */
    public function render(): string
    {
        return Blade::render('oneui::page-footer', [
            'url'  => $this->getUrl(),
            'year' => $this->getYear(),
        ]);
    }
    
    public function __toString(): string
    {
        return $this->render();
    }
    
}
