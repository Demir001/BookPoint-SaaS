# Architecture Guide

This document explains the internal structure of BookPoint for developers who wish to customize it.

## Multi-Tenancy Strategy

BookPoint uses a **Single Database, Column-Based** tenancy approach.
-   **Table Structure**: All tenant-aware tables (`services`, `staff`, `appointments`, etc.) have a `tenant_id` column.
-   **Global Scope**: The `App\Traits\BelongsToTenant` trait is applied to all tenant models. This trait adds a Global Scope to automatically filter queries by the current user's `tenant_id`.

```php
// App/Traits/BelongsToTenant.php
static::addGlobalScope('tenant', function (Builder $builder) {
    if (auth()->check() && auth()->user()->tenant_id) {
        $builder->where('tenant_id', auth()->user()->tenant_id);
    }
});
```

## Availability Engine

The core logic resides in `App\Services\AvailabilityService`.
-   **Method**: `getAvailableSlots(Staff $staff, Service $service, Carbon $date)`
-   **Algorithm**:
    1.  Fetches `Schedule` for the day.
    2.  Iterates from Start Time to End Time in increments of Service Duration.
    3.  Checks for collisions with `Break Time` and `Existing Appointments`.
    4.  Returns an array of valid start times.

## Admin Panel

Built with **FilamentPHP v3**.
-   **Resources**: Located in `app/Filament/Resources`.
-   **Tenancy**: Resources automatically respect the Global Scope.
-   **Translations**: Uses `Spatie\Translatable` for JSON fields (`name`, `description`, `bio`).

## Frontend

Built with **Livewire 3**.
-   **Component**: `App\Livewire\BookingWizard`.
-   **Design**: Custom Glassmorphism CSS in `resources/views/layouts/booking.blade.php`.
