<?php

namespace XMultibyte\OneUI\View\Components;

use Illuminate\View\Component;

class Modal extends Component
{
    public string $modalClasses;
    public string $dialogClasses;

    public function __construct(
        public string $id,
        public string $title = '',
        public string $size = 'md',
        public bool $centered = false,
        public bool $scrollable = false,
        public bool $static = false,
        public string $animation = 'fade',
        public ?string $footer = null,
        public ?string $options = null,
        public string $bodyClass = '',
    ) {
        $this->modalClasses = $this->buildModalClasses();
        $this->dialogClasses = $this->buildDialogClasses();
    }

    protected function buildModalClasses(): string
    {
        $classes = ['modal'];

        if ($this->animation !== 'none') {
            $classes[] = 'fade';
        }

        return implode(' ', $classes);
    }

    protected function buildDialogClasses(): string
    {
        $classes = ['modal-dialog'];

        if ($this->size !== 'md') {
            $classes[] = 'modal-' . $this->size;
        }

        if ($this->centered) {
            $classes[] = 'modal-dialog-centered';
        }

        if ($this->scrollable) {
            $classes[] = 'modal-dialog-scrollable';
        }

        // OneUI specific animation classes
        $animations = [
            'popin' => 'modal-dialog-popin',
            'popout' => 'modal-dialog-popout',
            'slideup' => 'modal-dialog-slideup',
            'slideright' => 'modal-dialog-slideright',
            'slideleft' => 'modal-dialog-slideleft',
            'fromright' => 'modal-dialog-fromright',
            'fromleft' => 'modal-dialog-fromleft',
        ];

        if (array_key_exists($this->animation, $animations)) {
            $classes[] = $animations[$this->animation];
        }

        return implode(' ', $classes);
    }

    public function render()
    {
        return view('oneui::components.modal');
    }
}
