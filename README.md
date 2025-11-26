# TallStackUI Select.Styled Wire Attributes Test

This is a test project demonstrating the fix for `wire:*` attributes support in TallStackUI's `select.styled` component.

## Problem

When using multiple `select.styled` components stacked vertically, closing one select would cause DOM conflicts. The select would close visually but remain open in the DOM, causing unexpected behavior with other selects on the page.

## Solution

This project demonstrates the fix by using `wire:key` attributes on multiple select components to properly identify each instance.

## Testing the Fix

1. After starting the server, navigate to: `http://localhost:8000/test-selects`
2. You'll see three select components with different options (fruits, colors, animals)
3. Each select uses `wire:key` to properly identify itself
4. Try opening and closing multiple selects - they should work independently without conflicts

## Related PR

This test project is related to the pull request:
- [Add support for wire:* attributes in select.styled component](https://github.com/tallstackui/tallstackui/pull/XXX)

## Key Files

- `app/Livewire/TestMultipleSelects.php` - The Livewire component
- `resources/views/livewire/test-multiple-selects.blade.php` - The view demonstrating multiple selects with `wire:key`
- `routes/web.php` - Route definition (see `/test-selects` route)

---

# TallStackUI Starter Kit (Original)

<p align="center"><a href="https://tallstackui.com" target="_blank"><img src="https://raw.githubusercontent.com/tallstackui/website/main/arts/tallstackui.svg" width="500"></a></p>

<p align="center">
    <img alt="Packagist Downloads" src="https://img.shields.io/packagist/dt/tallstackui/tallstackui?style=for-the-badge">
    <a href="https://laravel.com"><img alt="Laravel v10.x" src="https://img.shields.io/badge/Laravel-^v10.x-FF2D20?style=for-the-badge&logo=laravel"></a>
    <a href="https://php.net"><img alt="PHP 8.1" src="https://img.shields.io/badge/PHP-^8.1-777BB4?style=for-the-badge&logo=php"></a>
    <a href="https://livewire.laravel.com"><img alt="Livewire v3.x" src="https://img.shields.io/badge/Livewire-^v3.x-FB70A9?style=for-the-badge"></a>
</p>

## Welcome

This is the repository for the official TallStackUI starter kit for Laravel 12.

## Documentation

[Discover the starter kit by visiting the official documentation on the TallStackUI website.](https://tallstackui.com/docs/v2/starter-kit)
