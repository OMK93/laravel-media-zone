# Contributing to Laravel Media Zone

Thank you for considering contributing to Laravel Media Zone! We appreciate your time and effort.

## How to Contribute

### Reporting Bugs

If you find a bug, please open an issue on GitHub with:

- A clear and descriptive title
- Steps to reproduce the bug
- Expected behavior
- Actual behavior
- Your environment (Laravel version, PHP version, etc.)
- Screenshots if applicable

### Suggesting Features

Feature requests are welcome! Please open an issue with:

- A clear and descriptive title
- Detailed explanation of the feature
- Use cases and examples
- Why this feature would be useful to most users

### Pull Requests

We actively welcome your pull requests:

1. **Fork the repository** and create your branch from `main`
2. **Make your changes** with clear, descriptive commits
3. **Add tests** if applicable
4. **Update documentation** if needed
5. **Ensure tests pass** by running `composer test`
6. **Follow coding standards** by running `composer format`
7. **Submit a pull request**

#### Pull Request Guidelines

- **One feature per PR** - Keep PRs focused on a single feature or fix
- **Write tests** - All new features should include tests
- **Update docs** - Keep README.md and other docs up to date
- **Follow PSR-12** - We use Laravel Pint for code formatting
- **Descriptive commits** - Write clear commit messages

Example commit messages:
```
✅ Good: "Add support for video file uploads"
❌ Bad: "Update files"
```

## Development Setup

### Prerequisites

- PHP 8.1 or higher
- Composer
- Node.js and npm (for Vue component)

### Installation

1. Clone your fork:
```bash
git clone https://github.com/YOUR_USERNAME/laravel-media-zone.git
cd laravel-media-zone
```

2. Install dependencies:
```bash
composer install
npm install
```

3. Run tests:
```bash
composer test
```

### Running Tests

```bash
# Run all tests
composer test

# Run tests with coverage
composer test-coverage

# Run specific test
./vendor/bin/phpunit tests/Feature/MediaZoneUploadTest.php
```

### Code Style

We use Laravel Pint for code formatting:

```bash
# Format code
composer format

# Check code style
./vendor/bin/pint --test
```

### Building Vue Component

If you modify the Vue component:

```bash
# During development
npm run dev

# For production
npm run build
```

## Coding Standards

### PHP

- Follow **PSR-12** coding standards
- Use **type hints** wherever possible
- Write **descriptive variable names**
- Add **PHPDoc blocks** for classes and methods
- Keep methods **focused and small**

Example:
```php
/**
 * Upload media to a specific zone.
 *
 * @param  \Illuminate\Http\UploadedFile  $file
 * @param  string  $zone
 * @return \OKamal\LaravelMediaZone\Models\Media
 */
public function uploadToZone(UploadedFile $file, string $zone): Media
{
    // Implementation
}
```

### Vue/JavaScript

- Use **Vue 3 Composition API**
- Follow **Vue.js style guide**
- Use **ES6+ features**
- Write **clear prop definitions** with types and defaults

### Commit Messages

Follow the [Conventional Commits](https://www.conventionalcommits.org/) specification:

- `feat:` - New feature
- `fix:` - Bug fix
- `docs:` - Documentation changes
- `style:` - Code style changes (formatting)
- `refactor:` - Code refactoring
- `test:` - Adding or updating tests
- `chore:` - Maintenance tasks

Examples:
```
feat: add support for S3 storage
fix: resolve issue with large file uploads
docs: update installation instructions
refactor: simplify media sync logic
test: add tests for media deletion
```

## Testing

### Writing Tests

All new features should include tests. We use PHPUnit for testing.

Example test:
```php
<?php

namespace OKamal\LaravelMediaZone\Tests\Feature;

use OKamal\LaravelMediaZone\Tests\TestCase;
use Illuminate\Http\UploadedFile;

class MediaZoneUploadTest extends TestCase
{
    /** @test */
    public function it_can_upload_a_file()
    {
        $file = UploadedFile::fake()->image('photo.jpg');
        
        $response = $this->post(route('media-zone.store'), [
            'model' => 'App\\Models\\Post',
            'zone' => 'image',
            'image' => $file,
        ]);
        
        $response->assertSuccessful();
        $this->assertDatabaseHas('media', [
            'zone' => 'image',
        ]);
    }
}
```

## Documentation

When adding features, please update:

- **README.md** - Add usage examples
- **CHANGELOG.md** - Document changes
- **PHPDoc blocks** - Keep inline documentation current

## Questions?

If you have questions about contributing:

- Open a [Discussion](https://github.com/OMK93/laravel-media-zone/discussions)
- Email: e.omarkamal@gmail.com

## Code of Conduct

### Our Pledge

We are committed to providing a welcoming and inclusive experience for everyone. We expect all contributors to:

- Be respectful and considerate
- Accept constructive criticism gracefully
- Focus on what is best for the community
- Show empathy towards other community members

### Unacceptable Behavior

The following behaviors are unacceptable:

- Harassment, trolling, or insulting comments
- Personal or political attacks
- Publishing others' private information
- Any conduct that could reasonably be considered inappropriate

### Enforcement

Instances of unacceptable behavior may be reported to e.omarkamal@gmail.com. All complaints will be reviewed and investigated promptly and fairly.

## License

By contributing, you agree that your contributions will be licensed under the MIT License.

---

Thank you for contributing to Laravel Media Zone! 🎉