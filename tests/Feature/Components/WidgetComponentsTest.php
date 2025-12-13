<?php

use Illuminate\Foundation\Testing\Concerns\InteractsWithViews;

uses(InteractsWithViews::class);

// Widget Components Tests
test('stat widget renders with all properties', function () {
    $this->blade('
        <x-oneui::widgets.stat 
            icon="fa fa-users"
            title="Total Users"
            value="1,234"
            variant="primary"
            trend="up"
            trend-value="+12%"
        />
    ')
        ->assertSee('Total Users')
        ->assertSee('1,234')
        ->assertSee('fa-users', false)
        ->assertSee('+12%');
});

test('stat widget shows trend indicator', function () {
    $this->blade('<x-oneui::widgets.stat trend="down" trend-value="-5%" />')
        ->assertSee('fa-caret-down', false)
        ->assertSee('-5%');
});

test('tile widget renders correctly', function () {
    $this->blade('
        <x-oneui::widgets.tile 
            icon="fa fa-chart-bar"
            title="Revenue"
            value="$12,345"
            variant="success"
        />
    ')
        ->assertSee('Revenue')
        ->assertSee('$12,345')
        ->assertSee('fa-chart-bar', false);
});

test('avatar component renders with size', function () {
    $this->blade('
        <x-oneui::avatar 
            src="/path/to/avatar.jpg"
            alt="User Avatar"
            size="48"
        />
    ')
        ->assertSee('img-avatar', false)
        ->assertSee('img-avatar48', false)
        ->assertSee('User Avatar');
});

test('avatar supports rounded variant', function () {
    $this->blade('<x-oneui::avatar src="/avatar.jpg" rounded="true" />')
        ->assertSee('rounded-circle', false);
});

test('item wrapper renders with variant', function () {
    $this->blade('
        <x-oneui::item variant="primary">
            <i class="fa fa-home"></i>
        </x-oneui::item>
    ')
        ->assertSee('item-rounded', false)
        ->assertSee('bg-primary', false);
});
