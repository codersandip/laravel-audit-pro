# Changelog

All notable changes to `laravel-audit-pro` will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

---

## [1.0.0] — 2026-03-10

### Added
- `AuditLogger` core class with sync and queued logging support
- `HasActivityLog` trait for per-model event tracking (created / updated / deleted / restored)
- `ActivityObserver` that auto-logs Eloquent lifecycle events with before/after diffs
- `ActivityLog` Eloquent model with scopes: `event`, `forSubject`, `forCauser`, `dateRange`, `search`
- `AuditPro` Facade with `log()`, `startBatch()`, `endBatch()`, `getBatchUuid()` methods
- Global helper functions: `audit_log()`, `audit_batch()`, `audit_logs_for()`
- Batch logging support — group related events under a shared UUID
- Per-model `withoutAuditing()`, `disableAuditing()`, `enableAuditing()` controls
- `DisableLogging` middleware (`audit-pro.disable`) to suppress logging per-route
- `AuditProAuth` middleware (`audit-pro.auth`) with optional permission support
- Admin panel UI at `/audit-pro` — stat cards, table with filters, before/after diff modal
- CSV export (streaming, UTF-8 BOM, respects active filters)
- `audit-pro:clean` Artisan command with configurable retention policy
- `audit-pro:export` Artisan command with days / event / path options
- Publishable: config (`audit-pro-config`), migrations (`audit-pro-migrations`), views (`audit-pro-views`), assets (`audit-pro-assets`)
- Queue support via `LogActivityJob` (3 retries, 10s backoff, failure logging)
- Multi-guard auth support for causer resolution
- Request metadata capture: IP, User-Agent, Device, Browser, Platform, URL, Method
- `jenssegers/agent` integration for device/browser/OS detection
- Separate DB connection support for audit logs
- Configurable table name via `AUDIT_PRO_TABLE` env var
- Laravel 9 / 10 / 11 / 12 compatibility
- PHP 8.2+ support
- Feature test suite using Orchestra Testbench + SQLite in-memory

[1.0.0]: https://github.com/codersandip/laravel-audit-pro/releases/tag/v1.0.0
