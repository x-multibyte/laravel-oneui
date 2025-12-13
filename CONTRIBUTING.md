# Contributing to OneUI Laravel Package

Thank you for considering contributing to the OneUI Laravel Package! 

## How to Contribute

### Reporting Bugs

If you find a bug, please create an issue on GitHub with:
- A clear title and description
- Steps to reproduce the issue
- Expected vs actual behavior
- Laravel and PHP versions
- Any relevant code samples

### Suggesting Features

Feature requests are welcome! Please:
- Check if the feature has already been requested
- Provide a clear use case
- Explain how it would benefit the package

### Pull Requests

1. **Fork the repository**
2. **Create a feature branch**
   ```bash
   git checkout -b feature/my-new-feature
   ```

3. **Make your changes**
   - Follow PSR-12 coding standards
   - Add tests if applicable
   - Update documentation

4. **Commit your changes**
   ```bash
   git commit -m "Add some feature"
   ```

5. **Push to your fork**
   ```bash
   git push origin feature/my-new-feature
   ```

6. **Create a Pull Request**

### Coding Standards

- Follow [PSR-12](https://www.php-fig.org/psr/psr-12/) coding style
- Write clear, descriptive commit messages
- Add PHPDoc blocks for all methods
- Keep components simple and reusable

### Component Guidelines

When creating new Blade components:

1. **Props**: Use `@props` directive with default values
2. **Slots**: Use named slots for flexibility
3. **Assets**: Use `@push` and `@once` for CSS/JS
4. **Documentation**: Add usage examples to README.md
5. **Demo**: Add examples to the demo page

Example component structure:

```blade
@props([
    'variant' => 'primary',
    'size' => 'md',
])

@php
    $classes = "component-base component-{$variant} component-{$size}";
@endphp

<div {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</div>
```

### Testing

Before submitting a PR:

1. Test in Laravel 9, 10, and 11
2. Test with PHP 8.0, 8.1, 8.2
3. Ensure all existing components still work
4. Test responsive behavior

### Documentation

- Update README.md with new components
- Add code examples
- Update CHANGELOG.md
- Document any breaking changes

## Code of Conduct

- Be respectful and inclusive
- Welcome newcomers
- Focus on constructive feedback
- Help others learn

## Questions?

Feel free to open an issue for any questions about contributing!

---

Thank you for helping make OneUI Laravel Package better! 🎉
