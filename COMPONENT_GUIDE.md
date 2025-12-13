# OneUI Component Usage Guide

Complete reference for all 99+ Blade components in the OneUI Laravel package.

---

## 📋 Table of Contents

1. [Layout Components](#layout-components)
2. [UI Components](#ui-components)
3. [Form Components](#form-components)
4. [Table Components](#table-components)
5. [Widget Components](#widget-components)
6. [Interactive Components](#interactive-components)

---

## Layout Components

### Page Container

The main wrapper for your pages with sidebar and header support.

**Props:**
- `sidebarVisible` (bool) - Show sidebar
- `sidebarPosition` (left|right) - Sidebar position
- `sidebarDark` (bool) - Dark sidebar theme
- `headerFixed` (bool) - Fixed header
- `contentLayout` (full|boxed|narrow) - Content width

**Example:**
```blade
<x-oneui::layouts.page-container sidebar-visible="true" sidebar-dark="true">
    <x-oneui::layouts.sidebar>...</x-oneui::layouts.sidebar>
    <x-oneui::layouts.header>...</x-oneui::layouts.header>
    <x-oneui::layouts.main>...</x-oneui::layouts.main>
</x-oneui::layouts.page-container>
```

### Header

Page header component.

**Slots:**
- Default - Header content

**Example:**
```blade
<x-oneui::layouts.header>
    <div class="content-header">
        <h1>Dashboard</h1>
    </div>
</x-oneui::layouts.header>
```

### Hero Section

Hero banner with title and subtitle.

**Props:**
- `title` (string, required) - Main title
- `subtitle` (string) - Subtitle text
- `variant` (primary|dark|image) - Hero style

**Example:**
```blade
<x-oneui::layouts.hero 
    title="Welcome to Dashboard" 
    subtitle="Manage your application" 
/>
```

---

## UI Components

### Alert

Display alert messages with different variants.

**Props:**
- `variant` (primary|success|info|warning|danger) - Alert color
- `dismissible` (bool) - Show close button
- `icon` (string) - Font Awesome icon class

**Example:**
```blade
<x-oneui::alert variant="success" dismissible>
    <strong>Success!</strong> Your changes have been saved.
</x-oneui::alert>
```

### Badge

Small status or count indicator.

**Props:**
- `variant` (primary|success|info|warning|danger|dark) - Badge color
- `rounded` (bool) - Rounded pill style

**Example:**
```blade
<x-oneui::badge variant="primary">New</x-oneui::badge>
<x-oneui::badge variant="success" rounded>5</x-oneui::badge>
```

### Button

Styled button component.

**Props:**
- `variant` (primary|secondary|success|danger|warning|info) - Button color
- `size` (sm|lg) - Button size
- `outline` (bool) - Outline style
- `block` (bool) - Full width

**Example:**
```blade
<x-oneui::button variant="primary" size="lg">
    <i class="fa fa-save me-1"></i> Save Changes
</x-oneui::button>
```

### Block

Content block with header and options.

**Props:**
- `title` (string) - Block title
- `subtitle` (string) - Block subtitle
- `variant` (bordered|rounded|shadow) - Block style

**Slots:**
- `tools` - Header tools/buttons
- Default - Block content

**Example:**
```blade
<x-oneui::block title="User Statistics">
    <x-slot:tools>
        <button class="btn btn-sm btn-primary">Refresh</button>
    </x-slot:tools>
    
    <p>Your content here</p>
</x-oneui::block>
```

### Modal

Bootstrap modal dialog.

**Props:**
- `id` (string, required) - Modal ID
- `title` (string) - Modal title
- `size` (sm|lg|xl) - Modal size
- `centered` (bool) - Center vertically
- `scrollable` (bool) - Scrollable content

**Slots:**
- `header` - Custom header
- `footer` - Modal footer buttons
- Default - Modal body

**Example:**
```blade
<button data-bs-toggle="modal" data-bs-target="#myModal">Open</button>

<x-oneui::modal id="myModal" title="Confirm" size="lg">
    <p>Are you sure you want to continue?</p>
    
    <x-slot:footer>
        <x-oneui::button variant="secondary" data-bs-dismiss="modal">Cancel</x-oneui::button>
        <x-oneui::button variant="primary">Confirm</x-oneui::button>
    </x-slot:footer>
</x-oneui::modal>
```

### Progress Bar

Display progress indication.

**Props:**
- `value` (int, 0-100) - Progress percentage
- `variant` (primary|success|info|warning|danger) - Bar color
- `striped` (bool) - Striped pattern
- `animated` (bool) - Animated stripes

**Example:**
```blade
<x-oneui::progress value="75" variant="success" striped animated />
```

### Tabs

Tabbed content navigation.

**Props:**
- `tabs` (array, required) - Tab definitions
- `active` (string) - Active tab ID
- `variant` (pills|) - Tab style

**Slots:**
- Named slots for each tab content

**Example:**
```blade
<x-oneui::tabs :tabs="['Profile', 'Settings', 'Activity']" active="Profile">
    <x-slot:Profile>
        <p>Profile content</p>
    </x-slot:Profile>
    
    <x-slot:Settings>
        <p>Settings content</p>
    </x-slot:Settings>
    
    <x-slot:Activity>
        <p>Activity content</p>
    </x-slot:Activity>
</x-oneui::tabs>
```

---

## Form Components

### Input

Text input field with label and validation.

**Props:**
- `name` (string, required) - Input name
- `type` (text|email|password|number|tel|url) - Input type
- `label` (string) - Field label
- `placeholder` (string) - Placeholder text
- `value` (string) - Default value
- `required` (bool) - Required field
- `disabled` (bool) - Disabled state

**Example:**
```blade
<x-oneui::forms.input 
    name="email" 
    type="email" 
    label="Email Address"
    placeholder="john@example.com"
    required
/>
```

### Checkbox

Checkbox input with label.

**Props:**
- `name` (string, required) - Checkbox name
- `label` (string) - Checkbox label
- `value` (string) - Checkbox value
- `checked` (bool) - Checked state

**Example:**
```blade
<x-oneui::forms.checkbox 
    name="terms" 
    label="I agree to the terms and conditions"
    required
/>
```

### Switch

Toggle switch component.

**Props:**
- `name` (string, required) - Switch name
- `label` (string) - Switch label
- `checked` (bool) - Checked state
- `inline` (bool) - Inline display

**Example:**
```blade
<x-oneui::forms.switch 
    name="notifications" 
    label="Enable email notifications"
/>
```

### File Input

File upload field.

**Props:**
- `name` (string, required) - Input name
- `label` (string) - Field label
- `multiple` (bool) - Allow multiple files
- `accept` (string) - Accepted file types

**Example:**
```blade
<x-oneui::forms.file 
    name="avatar" 
    label="Profile Picture"
    accept="image/*"
/>
```

### Label

Form label with optional required indicator.

**Props:**
- `for` (string) - Associated input ID
- `required` (bool) - Show required asterisk

**Example:**
```blade
<x-oneui::forms.label for="username" required>
    Username
</x-oneui::forms.label>
```

---

## Table Components

### Table

Responsive table wrapper.

**Props:**
- `striped` (bool) - Striped rows
- `hover` (bool) - Hover effect
- `bordered` (bool) - Bordered cells
- `borderless` (bool) - No borders
- `vcenter` (bool) - Vertical center alignment
- `headers` (array) - Table headers

**Example:**
```blade
<x-oneui::table striped hover :headers="['Name', 'Email', 'Role']">
    <x-oneui::table.tr>
        <x-oneui::table.td>John Doe</x-oneui::table.td>
        <x-oneui::table.td>john@example.com</x-oneui::table.td>
        <x-oneui::table.td>Admin</x-oneui::table.td>
    </x-oneui::table.tr>
</x-oneui::table>
```

### Table Row

Table row with variant support.

**Props:**
- `variant` (primary|success|danger|warning|info) - Row color

**Example:**
```blade
<x-oneui::table.tr variant="success">
    <x-oneui::table.td>Active</x-oneui::table.td>
</x-oneui::table.tr>
```

---

## Widget Components

### Stat Widget

Statistics display widget.

**Props:**
- `icon` (string, required) - Font Awesome icon
- `title` (string) - Stat title
- `value` (string) - Stat value
- `variant` (primary|success|info|warning|danger) - Color theme
- `trend` (up|down) - Trend direction
- `trend-value` (string) - Trend percentage

**Example:**
```blade
<x-oneui::widgets.stat 
    icon="fa fa-users"
    title="Total Users"
    value="1,234"
    variant="primary"
    trend="up"
    trend-value="+12%"
/>
```

### Tile Widget

Clickable dashboard tile.

**Props:**
- `href` (string) - Link URL
- `icon` (string) - Font Awesome icon
- `title` (string) - Tile title
- `value` (string) - Tile value
- `variant` (primary|success|info|warning|danger) - Color theme

**Example:**
```blade
<x-oneui::widgets.tile 
    href="/projects"
    icon="fa fa-rocket"
    title="Projects"
    value="42"
    variant="info"
/>
```

### Avatar

User avatar image.

**Props:**
- `src` (string, required) - Image URL
- `alt` (string) - Alt text
- `size` (int) - Image size (32, 48, 64, 96, 128)
- `rounded` (bool) - Rounded circle

**Example:**
```blade
<x-oneui::avatar 
    src="/path/to/avatar.jpg"
    alt="John Doe"
    size="64"
    rounded
/>
```

---

## Interactive Components

### Carousel

Bootstrap carousel/slider.

**Props:**
- `fade` (bool) - Fade transition
- `controls` (bool) - Show prev/next arrows
- `indicators` (bool) - Show indicators

**Example:**
```blade
<x-oneui::carousel fade controls>
    <x-oneui::carousel-item active>
        <img src="slide1.jpg" class="d-block w-100">
    </x-oneui::carousel-item>
    <x-oneui::carousel-item>
        <img src="slide2.jpg" class="d-block w-100">
    </x-oneui::carousel-item>
</x-oneui::carousel>
```

### Rating

Star rating display.

**Props:**
- `max` (int) - Maximum stars
- `value` (int) - Current rating
- `readonly` (bool) - Read-only mode

**Example:**
```blade
<x-oneui::rating max="5" value="4" readonly />
```

### Spinner

Loading spinner indicator.

**Props:**
- `variant` (spinner|grow) - Spinner style
- `size` (sm|) - Spinner size

**Example:**
```blade
<x-oneui::spinner />
<x-oneui::spinner variant="grow" size="sm" />
```

### Code

Code syntax highlighting.

**Props:**
- `language` (php|javascript|html|css|...) - Programming language

**Example:**
```blade
<x-oneui::code language="php">
<?php
echo "Hello World!";
</x-oneui::code>
```

---

## Best Practices

### Component Composition

Combine components for powerful UIs:

```blade
<x-oneui::block title="User Profile">
    <div class="row">
        <div class="col-md-3 text-center">
            <x-oneui::avatar src="/avatar.jpg" size="128" rounded />
        </div>
        <div class="col-md-9">
            <h3>John Doe</h3>
            <x-oneui::badge variant="success">Active</x-oneui::badge>
            
            <x-oneui::forms.input name="email" label="Email" value="john@example.com" />
            
            <x-oneui::button variant="primary">Save</x-oneui::button>
        </div>
    </div>
</x-oneui::block>
```

### Dark Mode Support

Most components automatically support dark mode when enabled in OneUI settings.

### Responsive Design

All components are mobile-first and fully responsive.

---

## Need Help?

- 📖 [Full Documentation](https://github.com/x-multibyte/laravel-oneui)
- 💡 [Example Pages](/examples/kitchen-sink)
- 🐛 [Report Issues](https://github.com/x-multibyte/laravel-oneui/issues)
