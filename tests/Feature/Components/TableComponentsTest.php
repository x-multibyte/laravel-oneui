<?php

use Illuminate\Foundation\Testing\Concerns\InteractsWithViews;

uses(InteractsWithViews::class);

// Table Components Tests
test('table component renders with variants', function () {
    $this->blade('
        <x-oneui::table striped="true" hover="true">
            <tbody><tr><td>Test</td></tr></tbody>
        </x-oneui::table>
    ')
        ->assertSee('class="table-responsive"', false)
        ->assertSee('table-striped', false)
        ->assertSee('table-hover', false);
});

test('table renders with headers from prop', function () {
    $this->blade('<x-oneui::table :headers="[\'Name\', \'Email\']" />')
        ->assertSee('Name')
        ->assertSee('Email')
        ->assertSee('<thead', false);
});

test('table row component renders with variant', function () {
    $this->blade('
        <x-oneui::table.tr variant="success">
            <td>Test</td>
        </x-oneui::table.tr>
    ')
        ->assertSee('table-success', false);
});

test('table header cell renders correctly', function () {
    $this->blade('<x-oneui::table.th>Header</x-oneui::table.th>')
        ->assertSee('<th', false)
        ->assertSee('Header');
});

test('table data cell renders correctly', function () {
    $this->blade('<x-oneui::table.td>Data</x-oneui::table.td>')
        ->assertSee('<td', false)
        ->assertSee('Data');
});

test('table supports borderless variant', function () {
    $this->blade('<x-oneui::table borderless="true" />')
        ->assertSee('table-borderless', false);
});

test('table supports vcenter alignment', function () {
    $this->blade('<x-oneui::table vcenter="true" />')
        ->assertSee('table-vcenter', false);
});
