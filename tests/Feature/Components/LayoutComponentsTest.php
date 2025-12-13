<?php

use Illuminate\Foundation\Testing\Concerns\InteractsWithViews;

uses(InteractsWithViews::class);

// Layout Components Tests
test('page container component renders correctly', function () {
    $this->blade('<x-oneui::layouts.page-container sidebar-visible="true" />')
        ->assertSee('id="page-container"', false)
        ->assertSee('sidebar-o', false);
});

test('header component renders correctly', function () {
    $this->blade('<x-oneui::layouts.header />')
        ->assertSee('id="page-header"', false);
});

test('hero component renders with title', function () {
    $this->blade('<x-oneui::layouts.hero title="Test Title" />')
        ->assertSee('Test Title')
        ->assertSee('class="bg-body-light"', false);
});

test('content component renders correctly', function () {
    $this->blade('<x-oneui::layouts.content>Test Content</x-oneui::layouts.content>')
        ->assertSee('Test Content')
        ->assertSee('class="content"', false);
});

test('footer component renders correctly', function () {
    $this->blade('<x-oneui::layouts.footer />')
        ->assertSee('id="page-footer"', false);
});
