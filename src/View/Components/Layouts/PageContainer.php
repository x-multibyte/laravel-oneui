<?php

namespace XMultibyte\OneUI\View\Components\Layouts;

use Illuminate\View\Component;

class PageContainer extends Component
{
    public string $containerClass;

    public function __construct(
        public string $id = 'page-container',
        // Sidebar options
        public string $sidebarPosition = 'left',
        public bool $sidebarVisible = true,
        public bool $sidebarVisibleXs = false,
        public bool $sidebarDark = true,
        public bool $sidebarMini = false,
        // Side overlay options
        public bool $sideOverlayHover = false,
        public bool $sideOverlayVisible = false,
        public bool $enablePageOverlay = true,
        // Scroll options
        public bool $sideScroll = true,
        // Header options
        public bool $headerFixed = false,
        public bool $headerDark = false,
        // Content layout
        public string $contentLayout = 'full',
    ) {
        $this->containerClass = $this->buildContainerClass();
    }

    protected function buildContainerClass(): string
    {
        $classes = [];

        // Sidebar classes
        if ($this->sidebarPosition === 'right') {
            $classes[] = 'sidebar-r';
        }

        if ($this->sidebarMini) {
            $classes[] = 'sidebar-mini';
        }

        if ($this->sidebarVisible) {
            $classes[] = 'sidebar-o';
        }

        if ($this->sidebarVisibleXs) {
            $classes[] = 'sidebar-o-xs';
        }

        if ($this->sidebarDark) {
            $classes[] = 'sidebar-dark';
        }

        // Side overlay classes
        if ($this->sideOverlayHover) {
            $classes[] = 'side-overlay-hover';
        }

        if ($this->sideOverlayVisible) {
            $classes[] = 'side-overlay-o';
        }

        if ($this->enablePageOverlay) {
            $classes[] = 'enable-page-overlay';
        }

        // Scroll
        if ($this->sideScroll) {
            $classes[] = 'side-scroll';
        }

        // Header classes
        if ($this->headerFixed) {
            $classes[] = 'page-header-fixed';
        }

        if ($this->headerDark) {
            $classes[] = 'page-header-dark';
        }

        // Content layout classes
        if ($this->contentLayout === 'boxed') {
            $classes[] = 'main-content-boxed';
        } elseif ($this->contentLayout === 'narrow') {
            $classes[] = 'main-content-narrow';
        }

        return implode(' ', $classes);
    }

    public function render()
    {
        return view('oneui::components.layouts.page-container');
    }
}
