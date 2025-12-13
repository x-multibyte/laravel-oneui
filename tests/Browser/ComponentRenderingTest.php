<?php

use Laravel\Dusk\Browser;

// Layout Components Browser Tests
test('layout components render correctly in browser', function () {
    $this->browse(function (Browser $browser) {
        $browser->visit('/test/components/layout')
                ->assertSee('OneUI Components')
                ->assertPresent('#page-container')
                ->assertPresent('#page-header')
                ->assertVisible('.content');
    });
});

// Form Components Interactivity
test('form components are interactive', function () {
    $this->browse(function (Browser $browser) {
        $browser->visit('/test/components/forms')
                ->type('input[name="email"]', 'test@example.com')
                ->assertInputValue('input[name="email"]', 'test@example.com')
                ->click('input[type="checkbox"]')
                ->assertChecked('input[type="checkbox"]');
    });
});

// Carousel Navigation
test('carousel navigation works', function () {
    $this->browse(function (Browser $browser) {
        $browser->visit('/test/components/interactive')
                ->assertPresent('.carousel')
                ->click('.carousel-control-next')
                ->pause(500)
                ->assertPresent('.carousel-item.active');
    });
});

// Modal Functionality
test('modal opens and closes', function () {
    $this->browse(function (Browser $browser) {
        $browser->visit('/test/components/ui')
                ->click('button[data-bs-toggle="modal"]')
                ->waitFor('.modal.show')
                ->assertVisible('.modal-content')
                ->click('.modal .btn-close')
                ->waitUntilMissing('.modal.show');
    });
});

// Responsive Design
test('responsive layout works on different screen sizes', function () {
    $this->browse(function (Browser $browser) {
        // Test desktop
        $browser->resize(1920, 1080)
                ->visit('/test/components/layout')
                ->assertPresent('#sidebar');

        // Test mobile
        $browser->resize(375, 667)
                ->visit('/test/components/layout')
                ->assertPresent('#page-container');
    });
});

// Dark Mode Toggle
test('dark mode toggle works', function () {
    $this->browse(function (Browser $browser) {
        $browser->visit('/test/components/layout')
                ->click('[data-toggle="layout"][data-action="dark_mode_toggle"]')
                ->pause(300)
                ->assertAttribute('#page-container', 'class', '*dark*');
    });
});

// Table Components
test('table components render correctly', function () {
    $this->browse(function (Browser $browser) {
        $browser->visit('/test/components/tables')
                ->assertPresent('.table')
                ->assertVisible('thead th')
                ->assertVisible('tbody tr');
    });
});

// Widget Components
test('widget components display correctly', function () {
    $this->browse(function (Browser $browser) {
        $browser->visit('/test/components/widgets')
                ->assertPresent('.block')
                ->assertSeeIn('.fs-2', '1,234'); // Stat value
    });
});
