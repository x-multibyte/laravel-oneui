# Laravel OneUI
---

## About

This package provides a comprehensive set of **reusable Blade components** for the [OneUI Admin Template](https://pixelcave.com/products/oneui), making it incredibly easy to build beautiful Laravel admin panels and dashboards.

### Features

- **50+ Pre-built Components** - Forms, tables, charts, modals, and more
- **Zero Configuration** - Works out of the box
- **Fully Responsive** - Mobile-first design
- **Laravel 11 12** - Full compatibility
- **Highly Customizable** - Extend and override easily
- **Well Documented** - Clear examples for every component
- **Asset Management** - Automatic CSS/JS loading with `@push` directives

---

## Requirements

- PHP 8.2 or higher
- Laravel 11 & 12
- OneUI 5.x assets (included in this package)

---

## Installation

### Step 1: Install via Composer

```bash
composer require x-multibyte/laravel-oneui
```

### Step 2: Publish Assets

Publish the OneUI assets (CSS, JS, images, fonts) to your `public` directory:

```bash
php artisan vendor:publish --tag=oneui-assets --force
```

This will copy all assets to `public/assets/`.

### Step 3: (Optional) Publish Configuration

If you need to customize the package configuration:

```bash
php artisan vendor:publish --tag=oneui-config
```

---

## Quick Start

### Basic Layout

Create a new Blade view and extend the OneUI layout:

```blade
@extends('oneui::layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="content">
        <h1>Welcome to OneUI Laravel!</h1>
        
        <x-oneui::card title="Getting Started">
            <p>Start building your admin panel with beautiful components.</p>
        </x-oneui::card>
    </div>
@endsection
```

### Custom Sidebar

```blade
@extends('oneui::layouts.app')

@section('content')
    <!-- Your content -->
@endsection

@section('sidebar')
    <nav class="nav-main">
        <ul class="nav-main-items">
            <li class="nav-main-item">
                <a class="nav-main-link active" href="{{ route('dashboard') }}">
                    <i class="nav-main-link-icon si si-speedometer"></i>
                    <span class="nav-main-link-name">Dashboard</span>
                </a>
            </li>
            <li class="nav-main-item">
                <a class="nav-main-link" href="{{ route('users.index') }}">
                    <i class="nav-main-link-icon si si-users"></i>
                    <span class="nav-main-link-name">Users</span>
                </a>
            </li>
        </ul>
    </nav>
@endsection
```

---

## Component Documentation

### UI Components

#### Cards & Blocks

```blade
{{-- Simple Card --}}
<x-oneui::card title="Card Title">
    Card content goes here
</x-oneui::card>

{{-- Block with Options --}}
<x-oneui::block title="Block Title">
    <x-slot:options>
        <x-oneui::block-option type="content_toggle" />
        <x-oneui::block-option type="fullscreen_toggle" />
    </x-slot:options>
    
    Block content
</x-oneui::block>
```

#### Alerts

```blade
<x-oneui::alert variant="success" dismissible>
    Operation completed successfully!
</x-oneui::alert>

<x-oneui::alert variant="danger" icon="fa fa-times">
    An error occurred!
</x-oneui::alert>
```

#### Badges

```blade
<x-oneui::badge variant="primary">New</x-oneui::badge>
<x-oneui::badge variant="success" rounded>Active</x-oneui::badge>
```

#### Ribbons

```blade
<x-oneui::ribbon text="Hot" color="danger" position="top-right">
    <div class="block">
        <!-- Your content -->
    </div>
</x-oneui::ribbon>
```

---

### Form Components

#### Input Fields

```blade
<x-oneui::forms.input 
    name="email" 
    label="Email Address" 
    type="email" 
    placeholder="user@example.com"
    required 
/>
```

#### Select Dropdown

```blade
<x-oneui::forms.select 
    name="country" 
    label="Country" 
    :options="['us' => 'United States', 'uk' => 'United Kingdom']"
    placeholder="Choose a country"
/>
```

#### Textarea

```blade
<x-oneui::forms.textarea 
    name="description" 
    label="Description" 
    rows="5"
/>
```

#### Checkbox & Switch

```blade
<x-oneui::forms.checkbox 
    name="terms" 
    label="I agree to terms" 
/>

<x-oneui::forms.checkbox 
    name="notifications" 
    label="Enable Notifications" 
    switch 
/>
```

#### Date Picker (Flatpickr)

```blade
<x-oneui::forms.date-picker 
    name="start_date" 
    label="Start Date" 
    mode="range"
/>
```

#### Rich Text Editor (CKEditor 5)

```blade
<x-oneui::forms.editor 
    name="content" 
    label="Article Content"
>
    <p>Initial content...</p>
</x-oneui::forms.editor>
```

#### Select2

```blade
<x-oneui::forms.select2 
    name="tags" 
    label="Tags" 
    :options="['laravel' => 'Laravel', 'php' => 'PHP']"
    multiple
    tags
/>
```

#### Range Slider

```blade
<x-oneui::forms.range-slider 
    name="price" 
    label="Price Range" 
    min="0" 
    max="1000" 
    from="200" 
    to="800" 
    type="double"
    prefix="$"
/>
```

#### File Upload (Dropzone)

```blade
<x-oneui::forms.dropzone 
    name="files" 
    label="Upload Files"
    url="/upload"
    maxFiles="5"
/>
```

---

### Tables

#### Simple Table

```blade
<x-oneui::table.simple striped hover responsive>
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
        </tr>
    </thead>
    <tbody>
        @foreach($users as $user)
            <tr>
                <td>{{ $user->id }}</td>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
            </tr>
        @endforeach
    </tbody>
</x-oneui::table.simple>
```

#### DataTables

```blade
<x-oneui::table.datatable id="users-table" variant="full">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <!-- Your data -->
    </tbody>
</x-oneui::table.datatable>
```

**Variants**: `simple`, `full`, `buttons`, `responsive`

---

### Interactive Components

#### Tabs

```blade
<x-oneui::tabs :tabs="[
    ['id' => 'home', 'title' => 'Home', 'icon' => 'fa fa-home'],
    ['id' => 'profile', 'title' => 'Profile', 'icon' => 'fa fa-user'],
]" active="home">
    <x-slot:home>
        <p>Home content</p>
    </x-slot:home>
    <x-slot:profile>
        <p>Profile content</p>
    </x-slot:profile>
</x-oneui::tabs>
```

#### Modals

```blade
{{-- Trigger Button --}}
<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#myModal">
    Open Modal
</button>

{{-- Modal --}}
<x-oneui::modal id="myModal" title="Modal Title" size="lg" centered>
    <p>Modal content goes here</p>
    
    <x-slot:footer>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary">Save</button>
    </x-slot:footer>
</x-oneui::modal>
```

#### Notifications (Flash Messages)

Add to your layout:

```blade
<x-oneui::notify-listener />
```

Then in your controller:

```php
return redirect()->back()->with('success', 'Operation successful!');
return redirect()->back()->with('error', 'Something went wrong!');
return redirect()->back()->with('info', 'Just so you know...');
return redirect()->back()->with('warning', 'Be careful!');
```

#### SweetAlert2

```blade
<x-oneui::swal 
    title="Are you sure?" 
    text="This action cannot be undone" 
    icon="warning"
    confirmText="Yes, delete it!"
    cancelText="Cancel"
>
    <button class="btn btn-danger">Delete</button>
</x-oneui::swal>
```

#### Popovers & Tooltips

```blade
<x-oneui::popover title="Popover Title" content="Popover content" placement="top">
    Click me
</x-oneui::popover>

<x-oneui::tooltip title="Tooltip text" placement="bottom">
    Hover me
</x-oneui::tooltip>
```

#### Steps / Wizard

```blade
<x-oneui::steps :steps="[
    ['title' => 'Registration', 'completed' => true],
    ['title' => 'Personal Info', 'active' => true],
    ['title' => 'Completion'],
]" variant="simple" :progress="66.6">
    <p>Current step content...</p>
</x-oneui::steps>
```

---

### Advanced Components

#### Charts (Chart.js)

```blade
@php
    $chartData = [
        'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'May'],
        'datasets' => [[
            'label' => 'Sales',
            'data' => [12, 19, 3, 5, 2],
            'backgroundColor' => 'rgba(54, 162, 235, 0.2)',
            'borderColor' => 'rgba(54, 162, 235, 1)',
        ]]
    ];
@endphp

<x-oneui::chart type="line" :data="$chartData" height="300px" />
```

#### Calendar (FullCalendar)

```blade
@php
    $events = [
        ['title' => 'Meeting', 'start' => '2024-01-15', 'color' => '#82b54b'],
        ['title' => 'Conference', 'start' => '2024-01-20', 'end' => '2024-01-22'],
    ];
@endphp

<x-oneui::calendar :events="$events" />
```

#### Gallery (Lightbox)

```blade
<x-oneui::gallery class="row">
    <div class="col-md-4">
        <x-oneui::gallery-item 
            src="path/to/large.jpg" 
            thumbnail="path/to/thumb.jpg" 
            title="Image Title" 
        />
    </div>
</x-oneui::gallery>
```

#### Timeline

```blade
<x-oneui::timeline centered>
    <x-oneui::timeline-item 
        icon="fa fa-briefcase" 
        iconColor="bg-success" 
        time="2 hours ago" 
        title="New Project"
    >
        <p>Project details...</p>
    </x-oneui::timeline-item>
</x-oneui::timeline>
```

---

## Configuration

After publishing the config file, you can customize various aspects:

```php
// config/oneui.php

return [
    'layout' => [
        'sidebar_dark' => true,
        'header_fixed' => true,
        'sidebar_mini' => false,
    ],
    
    'assets' => [
        'path' => 'assets',
    ],
];
```

---

## Customization

### Overriding Views

Publish the views to customize them:

```bash
php artisan vendor:publish --tag=oneui-views
```

Views will be copied to `resources/views/vendor/oneui/`.

### Custom Components

Create your own components that extend OneUI components:

```blade
{{-- resources/views/components/my-card.blade.php --}}
<x-oneui::card {{ $attributes }}>
    <div class="custom-wrapper">
        {{ $slot }}
    </div>
</x-oneui::card>
```

---

## Examples

Check out the demo page included in the package:

```blade
{{-- routes/web.php --}}
Route::get('/demo', function () {
    return view('oneui::examples.interactive');
});
```

---

## Contributing

Contributions are welcome! Please feel free to submit a Pull Request.

---

## License

This package is open-sourced software licensed under the [MIT license](LICENSE).

---

## Credits

- [OneUI](https://pixelcave.com/products/oneui) - The amazing admin template
- [Laravel](https://laravel.com) - The PHP framework
- All contributors

---

## Support

For issues and questions:

- Email: roy@xmultibyte.com
- Issues: [GitHub Issues](https://github.com/x-multibyte/laravel-oneui/issues)
- Documentation: [Component Guide](COMPONENT_GUIDE.md)
- Examples: Visit `/oneui/examples/kitchen-sink` after installation

---

<p align="center">Made with love for the Laravel community</p>
