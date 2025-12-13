<?php

namespace XMultibyte\OneUI\View\Components;

use Illuminate\View\Component;

class Block extends Component
{
    public string $classes;
    public ?string $headerClass;
    public ?string $contentClass;

    public function __construct(
        public ?string $title = null,
        public ?string $theme = null,
        public ?string $mode = null,
        public bool $rounded = true,
        public bool $transparent = false,
        public bool $bordered = false,
        public bool $fullscreen = false,
        public bool $loading = false,
    ) {
        $this->classes = $this->buildClasses();
        $this->headerClass = $this->buildHeaderClass();
        $this->contentClass = $this->buildContentClass();
    }

    protected function buildClasses(): string
    {
        $classes = ['block'];

        if ($this->rounded) {
            $classes[] = 'block-rounded';
        }

        if ($this->theme) {
            $classes[] = 'block-themed';
        }

        if ($this->transparent) {
            $classes[] = 'block-transparent';
        }

        if ($this->bordered) {
            $classes[] = 'block-bordered';
        }

        if ($this->mode) {
            $classes[] = 'block-mode-' . $this->mode;
        }

        return implode(' ', $classes);
    }

    protected function buildHeaderClass(): string
    {
        $classes = ['block-header'];

        if ($this->theme) {
            $classes[] = 'block-header-default';
        } else {
            $classes[] = 'block-header-default';
        }

        return implode(' ', $classes);
    }

    protected function buildContentClass(): string
    {
        return 'block-content';
    }

    public function render()
    {
        return view('oneui::components.block');
    }
}
