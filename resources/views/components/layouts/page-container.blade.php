@props([
    // Sidebar options
    'sidebarPosition' => 'left',  // left, right
    'sidebarVisible' => true,  // sidebar-o
    'sidebarVisibleXs' => false,  // sidebar-o-xs
    'sidebarDark' => true,  // sidebar-dark
    'sidebarMini' => false,  // sidebar-mini
    
    // Side overlay options  
    'sideOverlayHover' => false,  // side-overlay-hover
    'sideOverlayVisible' => false,  // side-overlay-o
    'enablePageOverlay' => true,  // enable-page-overlay
    
    // Scroll options
    'sideScroll' => true,  // side-scroll
    
    // Header options
    'headerFixed' => false,  // page-header-fixed
    'headerDark' => false,  // page-header-dark
    
    // Content layout
    'contentLayout' => 'full',  // full, boxed, narrow
    
    'id' => 'page-container',
])

@php
    $classes = [];
    
    // Sidebar classes
    if ($sidebarPosition === 'right') {
        $classes[] = 'sidebar-r';
    }
    
    if ($sidebarMini) {
        $classes[] = 'sidebar-mini';
    }
    
    if ($sidebarVisible) {
        $classes[] = 'sidebar-o';
    }
    
    if ($sidebarVisibleXs) {
        $classes[] = 'sidebar-o-xs';
    }
    
    if ($sidebarDark) {
        $classes[] = 'sidebar-dark';
    }
    
    // Side overlay classes
    if ($sideOverlayHover) {
        $classes[] = 'side-overlay-hover';
    }
    
    if ($sideOverlayVisible) {
        $classes[] = 'side-overlay-o';
    }
    
    if ($enablePageOverlay) {
        $classes[] = 'enable-page-overlay';
    }
    
    // Scroll
    if ($sideScroll) {
        $classes[] = 'side-scroll';
    }
    
    // Header classes
    if ($headerFixed) {
        $classes[] = 'page-header-fixed';
    }
    
    if ($headerDark) {
        $classes[] = 'page-header-dark';
    }
    
    // Content layout classes
    if ($contentLayout === 'boxed') {
        $classes[] = 'main-content-boxed';
    } elseif ($contentLayout === 'narrow') {
        $classes[] = 'main-content-narrow';
    }
    
    $containerClass = implode(' ', $classes);
@endphp

<div id="{{ $id }}" {{ $attributes->merge(['class' => $containerClass]) }}>
    {{ $slot }}
</div>
