<?php

namespace XMultibyte\OneUI\View\Components;

use Illuminate\View\Component;
use Illuminate\Contracts\View\View;

/**
 * Page component.
 *
 * @property string $title
 */
class Page extends Component
{
    /**
     * Render the page view.
     *
     * @return View
     */
    public function render(): View
    {
        return view('oneui::components.page');
    }
}
