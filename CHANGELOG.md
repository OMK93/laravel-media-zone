# Changelog

All notable changes to `laravel-media-zone` will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

## [1.0.0] - 2025-11-14

### Added
- Initial release of Laravel Media Zone
- Polymorphic many-to-many media relationships with zone-based organization
- Vue 3 upload component with Bootstrap 5.3 styling
- Real-time upload progress tracking with cancel support
- Image preview support for uploaded files
- Automatic file type detection and icon display
- Per-model validation configuration system via `MediaZoneConfig` interface
- Automatic temporary file cleanup
- Artisan command `media-zone:cleanup` for manual cleanup
- Support for single and multiple file uploads per zone
- RESTful API for media upload and deletion
- Comprehensive documentation and usage examples
- Support for Laravel 10, 11, and 12
- Support for PHP 8.1, 8.2, 8.3, and 8.4
- Support for Vue 3.3, 3.4, and 3.5
- Support for Inertia.js 1.x and 2.x
- MIT License

### Features
- **HasMediaZones Trait**: Add media capabilities to any model
- **Zone Organization**: Group media by purpose (avatar, gallery, documents, etc.)
- **Automatic File Management**: Files moved from temp to permanent storage on model save
- **Orphan Cleanup**: Unused media automatically removed
- **Configurable Routes**: Enable/disable or customize package routes
- **Configurable Storage**: Support for any Laravel filesystem disk
- **Error Handling**: Graceful error handling with user-friendly messages
- **Accessibility**: ARIA labels and semantic HTML in Vue component
- **Mobile Responsive**: Touch-friendly upload interface

### Developer Experience
- Service Provider with automatic discovery
- Publishable config, migrations, and Vue components
- Clean, well-documented API
- PSR-12 compliant code
- Comprehensive README with examples
- Easy integration with existing Laravel projects

[Unreleased]: https://github.com/OMK93/laravel-media-zone/compare/v1.0.0...HEAD
[1.0.0]: https://github.com/OMK93/laravel-media-zone/releases/tag/v1.0.0