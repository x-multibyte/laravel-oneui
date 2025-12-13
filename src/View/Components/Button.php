<?php

namespace XMultibyte\OneUI\View\Components;

use Illuminate\View\Component;

class Button extends Component
{
    public string $classes;
    public string $tag;

    public function __construct(
        public string $variant = 'primary',
        public string $size = 'md',
        public bool $outline = false,
        public bool $alt = false,
        public bool $block = false,
        public bool $squared = false,
        public bool $disabled = false,
        public ?string $href = null,
        public string $type = 'button',
    ) {
        $this->tag = $this->href ? 'a' : 'button';
        $this->classes = $this->buildClasses();
    }

    protected function buildClasses(): string
    {
        $classes = ['btn'];

        // Variant
        if ($this->outline) {
            $classes[] = 'btn-outline-' . $this->variant;
        } elseif ($this->alt) {
            $classes[] = 'btn-alt-' . $this->variant;
        } else {
            $classes[] = 'btn-' . $this->variant;
        }

        // Size
        if ($this->size !== 'md') {
            $classes[] = 'btn-' . $this->size;
        }

        // Modifiers
        if ($this->block) {
            $classes[] = 'w-100';
        }

        if ($this->squared) {
            $classes[] = 'rounded-0';
        }

        return implode(' ', $classes);
    }

    public function render()
    {
        return view('oneui::components.button');
    }
}
