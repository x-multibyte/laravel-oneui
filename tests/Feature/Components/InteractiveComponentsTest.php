<?php

use Illuminate\Foundation\Testing\Concerns\InteractsWithViews;

uses(InteractsWithViews::class);

// Interactive Components Tests
test('carousel component renders with fade effect', function () {
    $this->blade('
        <x-oneui::carousel fade="true" controls="true">
            <x-oneui::carousel-item active="true">Slide 1</x-oneui::carousel-item>
        </x-oneui::carousel>
    ')
        ->assertSee('class="carousel slide carousel-fade"', false)
        ->assertSee('carousel-control-prev', false)
        ->assertSee('carousel-control-next', false);
});

test('carousel item renders with active state', function () {
    $this->blade('<x-oneui::carousel-item active="true">Content</x-oneui::carousel-item>')
        ->assertSee('carousel-item active', false)
        ->assertSee('Content');
});

test('offcanvas component renders with placement', function () {
    $this->blade('
        <x-oneui::offcanvas placement="end">
            Content here
        </x-oneui::offcanvas>
    ')
        ->assertSee('offcanvas-end', false)
        ->assertSee('Content here');
});

test('rating component renders stars', function () {
    $this->blade('<x-oneui::rating max="5" value="3" readonly="true" />')
        ->assertSee('class="rating"', false)
        ->assertSee('fa-star', false);
});

test('code component renders with syntax highlighting', function () {
    $this->blade('
        <x-oneui::code language="php">
            echo "Hello";
        </x-oneui::code>
    ')
        ->assertSee('language-php', false)
        ->assertSee('echo', false);
});

test('spinner component renders correctly', function () {
    $this->blade('<x-oneui::spinner variant="spinner" />')
        ->assertSee('spinner-border', false)
        ->assertSee('Loading', false);
});

test('modal component renders with size', function () {
    $this->blade('
        <x-oneui::modal id="test-modal" title="Test" size="lg">
            Modal content
        </x-oneui::modal>
    ')
        ->assertSee('id="test-modal"', false)
        ->assertSee('Test')
        ->assertSee('Modal content');
});
