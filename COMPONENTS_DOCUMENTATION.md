# Component Documentation

## Overview
This document describes the reusable Blade components created for the NarcWatch dashboard system. These components provide a consistent, maintainable, and efficient way to build user interfaces.

## CSS Variables & Utilities

### Color Palette
- `--primary-blue`: #1e3a8a
- `--secondary-blue`: #3b82f6
- `--success-green`: #10b981
- `--warning-orange`: #f59e0b
- `--danger-red`: #ef4444
- `--info-blue`: #3b82f6
- `--purple`: #8b5cf6
- `--pink`: #ec4899

### Spacing Scale
- `--space-1` to `--space-20`: Consistent spacing values
- Utility classes: `.p-1`, `.m-1`, `.mb-1`, `.mt-1`, etc.

### Typography
- Font sizes: `.text-xs` to `.text-4xl`
- Font weights: `.font-normal` to `.font-extrabold`

### Layout Utilities
- Flexbox: `.d-flex`, `.justify-content-center`, `.align-items-center`
- Gaps: `.gap-1` to `.gap-6`
- Widths: `.w-25`, `.w-50`, `.w-75`, `.w-100`

## Core Components

### 1. Page Layout (`x-page-layout`)
A comprehensive layout component that handles the entire page structure.

**Props:**
- `title`: Page title
- `subtitle`: Optional subtitle
- `icon`: Icon for the page
- `breadcrumb`: Breadcrumb navigation
- `actions`: Action buttons
- `stats`: Statistics cards data
- `filters`: Filter form
- `content`: Main content

**Usage:**
```blade
<x-page-layout title="Dashboard" icon="fas fa-home">
    <x-slot name="actions">
        <x-modern-button variant="primary">Add New</x-modern-button>
    </x-slot>
    <x-slot name="stats">
        @php
            $statsData = [
                ['title' => 'Total', 'value' => 100, 'icon' => 'fas fa-chart']
            ];
        @endphp
        {{ $statsData }}
    </x-slot>
</x-page-layout>
```

### 2. Data Table (`x-data-table`)
A flexible table component for displaying data with actions.

**Props:**
- `data`: Collection of data to display
- `columns`: Array of column definitions
- `actions`: Closure for action buttons
- `emptyMessage`: Message when no data
- `pagination`: Pagination links

**Usage:**
```blade
<x-data-table 
    :data="$users"
    :columns="[
        ['label' => 'Name', 'render' => fn($item) => '<strong>' . $item->name . '</strong>'],
        ['label' => 'Email', 'render' => fn($item) => $item->email]
    ]"
    :actions="function($item) {
        return '<a href=\"/edit/' . $item->id . '\" class=\"btn btn-primary\">Edit</a>';
    }"
/>
```

### 3. Stats Grid (`x-stats-grid`)
Displays statistics cards in a responsive grid.

**Props:**
- `stats`: Array of stat objects
- `columns`: Number of columns (2-6)

**Usage:**
```blade
<x-stats-grid :stats="$statsData" :columns="4" />
```

### 4. Filter Form (`x-filter-form`)
A standardized filter form with search and reset functionality.

**Props:**
- `action`: Form action URL
- `method`: HTTP method (default: GET)
- `columns`: Number of columns for layout

**Usage:**
```blade
<x-filter-form :action="route('dashboard.users.index')">
    <x-form-field label="Search" name="search" :value="request('search')" />
    <x-form-field label="Status" name="status" type="select" :options="['active' => 'Active']" />
</x-filter-form>
```

### 5. Form Field (`x-form-field`)
A comprehensive form field component supporting multiple input types.

**Props:**
- `label`: Field label
- `name`: Field name
- `type`: Input type (text, select, textarea, checkbox, radio, etc.)
- `value`: Field value
- `options`: Options for select/radio
- `required`: Required field
- `help`: Help text
- `error`: Error message

**Usage:**
```blade
<x-form-field 
    label="Email" 
    name="email" 
    type="email" 
    :value="old('email')" 
    required 
    help="Enter a valid email address"
/>
```

### 6. Modern Button (`x-modern-button`)
Enhanced button component with multiple variants and states.

**Props:**
- `variant`: Button style (primary, secondary, success, danger, warning, info, light, dark, outline)
- `size`: Button size (sm, md, lg)
- `icon`: Icon class
- `href`: Link URL
- `loading`: Loading state
- `disabled`: Disabled state

**Usage:**
```blade
<x-modern-button variant="primary" icon="fas fa-plus" href="/create">
    Add New
</x-modern-button>
```

### 7. Stats Card (`x-stats-card`)
Individual statistics card component.

**Props:**
- `title`: Card title
- `value`: Statistic value
- `icon`: Icon class
- `iconColor`: Icon background color
- `change`: Change indicator
- `changeType`: Change type (positive, negative, neutral)
- `href`: Optional link

**Usage:**
```blade
<x-stats-card 
    title="Total Users"
    :value="150"
    icon="fas fa-users"
    icon-color="linear-gradient(135deg, #3b82f6, #1d4ed8)"
/>
```

### 8. Tabbed Content (`x-tabbed-content`)
Component for creating tabbed interfaces.

**Props:**
- `tabs`: Array of tab objects
- `activeTab`: Index of active tab
- `id`: Unique ID for the component

**Usage:**
```blade
<x-tabbed-content :tabs="$tabs" :active-tab="0" />
```

## Best Practices

### 1. Component Composition
- Use slots for flexible content
- Compose complex layouts from simple components
- Keep components focused on single responsibilities

### 2. Data Handling
- Use closures for dynamic content rendering
- Pass data as arrays for consistency
- Handle empty states gracefully

### 3. Styling
- Use CSS variables for consistent theming
- Apply utility classes for spacing and layout
- Maintain responsive design principles

### 4. Performance
- Minimize component nesting
- Use efficient data structures
- Cache expensive operations

## Migration Guide

### From Old Templates
1. Replace manual HTML with component tags
2. Convert inline styles to utility classes
3. Use component props instead of hardcoded values
4. Implement consistent error handling

### Example Migration
**Before:**
```blade
<div class="row mb-5">
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="stats-card">
            <div class="card-body">
                <div class="stats-icon" style="background: linear-gradient(135deg, #3b82f6, #1d4ed8);">
                    <i class="fas fa-chart-line"></i>
                </div>
                <div class="stats-number">{{ $total }}</div>
                <div class="stats-label">Total</div>
            </div>
        </div>
    </div>
</div>
```

**After:**
```blade
<x-stats-grid :stats="[['title' => 'Total', 'value' => $total, 'icon' => 'fas fa-chart-line']]" />
```

## Benefits

1. **Consistency**: Uniform look and feel across all pages
2. **Maintainability**: Centralized styling and behavior
3. **Reusability**: Components can be used across different pages
4. **Efficiency**: Reduced code duplication
5. **Scalability**: Easy to add new features and modify existing ones
6. **Developer Experience**: Clear component APIs and documentation