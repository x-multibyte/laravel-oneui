<?php

use Illuminate\Foundation\Testing\Concerns\InteractsWithViews;

uses(InteractsWithViews::class);

// Form Components Tests
test('input component renders correctly', function () {
    $this->blade('<x-oneui::forms.input name="email" type="email" />')
        ->assertSee('name="email"', false)
        ->assertSee('type="email"', false)
        ->assertSee('form-control', false);
});

test('label component renders correctly', function () {
    $this->blade('<x-oneui::forms.label for="email">Email</x-oneui::forms.label>')
        ->assertSee('for="email"', false)
        ->assertSee('Email')
        ->assertSee('class="form-label"', false);
});

test('label shows required indicator', function () {
    $this->blade('<x-oneui::forms.label required="true">Name</x-oneui::forms.label>')
        ->assertSee('Name')
        ->assertSee('text-danger', false)
        ->assertSee('*');
});

test('switch component renders correctly', function () {
    $this->blade('<x-oneui::forms.switch name="notifications" label="Enable" />')
        ->assertSee('name="notifications"', false)
        ->assertSee('Enable')
        ->assertSee('form-switch', false);
});

test('file input component renders correctly', function () {
    $this->blade('<x-oneui::forms.file name="photo" />')
        ->assertSee('type="file"', false)
        ->assertSee('name="photo"', false);
});

test('file input supports multiple files', function () {
    $this->blade('<x-oneui::forms.file name="photos" multiple="true" />')
        ->assertSee('multiple', false);
});

test('floating label wrapper renders correctly', function () {
    $this->blade('
        <x-oneui::forms.floating>
            <input type="text" id="name" />
        </x-oneui::forms.floating>
    ')
        ->assertSee('class="form-floating"', false);
});

test('form block component renders correctly', function () {
    $this->blade('
        <x-oneui::forms.form-block type="checkbox" name="terms" value="1">
            I agree to terms
        </x-oneui::forms.form-block>
    ')
        ->assertSee('form-block', false)
        ->assertSee('I agree to terms');
});
