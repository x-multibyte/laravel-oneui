<?php

namespace XMultibyte\OneUI\View\Components;

use Illuminate\View\Component;

class Nav extends Component
{
    public string $classes;

    public function __construct(
        public string $variant = 'default',
        public bool $justified = false,
        public bool $fill = false,
        public bool $vertical = false,
    ) {
        $this->classes = $this->buildClasses();
    }

    protected function buildClasses(): string
    {
        $classes = ['nav'];

        if ($this->variant === 'tabs') {
            $classes[] = 'nav-tabs';
        } elseif ($this->variant === 'pills') {
            $classes[] = 'nav-pills';
        } elseif ($this->variant === 'underline') {
            $classes[] = 'nav-underline';
        }

        if ($this->justified) {
            $classes[] = 'nav-justified';
        }

        if ($this->fill) {
            $classes[] = 'nav-fill';
        }

        if ($this->vertical) {
            $classes[] = 'flex-column';
        }

        return implode(' ', $classes);
    }

    public function render()
    {
        return view('oneui::components.nav');
    }
}
