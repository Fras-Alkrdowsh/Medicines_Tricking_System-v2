# Forgot Password Implementation for Multi-Guard Authentication

This document explains the implementation of forgot password functionality for Users, Admins, and Pharmacists using Laravel Breeze with multiple authentication guards.

## Overview

The system now supports password reset functionality for three different user types:
- **Users** (web guard)
- **Admins** (admin guard) 
- **Pharmacists** (pharmacist guard)

## Implementation Details

### 1. Authentication Configuration (`config/auth.php`)

Added password reset brokers for admin and pharmacist guards:

```php
'passwords' => [
    'users' => [
        'provider' => 'users',
        'table' => 'password_reset_tokens',
        'expire' => 60,
        'throttle' => 60,
    ],
    'admins' => [
        'provider' => 'admins',
        'table' => 'password_reset_tokens',
        'expire' => 60,
        'throttle' => 60,
    ],
    'pharmacists' => [
        'provider' => 'pharmacists',
        'table' => 'password_reset_tokens',
        'expire' => 60,
        'throttle' => 60,
    ],
],
```

### 2. Controllers

#### Admin Controllers
- `app/Http/Controllers/Admin/Auth/PasswordResetLinkController.php` - Handles forgot password requests
- `app/Http/Controllers/Admin/Auth/NewPasswordController.php` - Handles password reset

#### Pharmacist Controllers
- `app/Http/Controllers/Pharmacist/Auth/PasswordResetLinkController.php` - Handles forgot password requests
- `app/Http/Controllers/Pharmacist/Auth/NewPasswordController.php` - Handles password reset

### 3. Routes

#### Admin Routes (`routes/admin-auth.php`)
```php
Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])
    ->name('password.request');

Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])
    ->name('password.email');

Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])
    ->name('password.reset');

Route::post('reset-password', [NewPasswordController::class, 'store'])
    ->name('password.store');
```

#### Pharmacist Routes (`routes/pharmacist-auth.php`)
```php
Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])
    ->name('password.request');

Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])
    ->name('password.email');

Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])
    ->name('password.reset');

Route::post('reset-password', [NewPasswordController::class, 'store'])
    ->name('password.store');
```

### 4. Models

#### Admin Model (`app/Models/Admin.php`)
Added `sendPasswordResetNotification` method to use custom notification.

#### Pharmacist Model (`app/Models/Pharmacist.php`)
Added `sendPasswordResetNotification` method to use custom notification.

### 5. Notifications

#### Admin Notification (`app/Notifications/AdminResetPasswordNotification.php`)
Custom notification that generates admin-specific reset URLs.

#### Pharmacist Notification (`app/Notifications/PharmacistResetPasswordNotification.php`)
Custom notification that generates pharmacist-specific reset URLs.

### 6. Views

#### Admin Views
- `resources/views/admin/auth/forgot-password.blade.php` - Forgot password form
- `resources/views/admin/auth/reset-password.blade.php` - Reset password form

#### Pharmacist Views
- `resources/views/pharmacist/auth/forgot-password.blade.php` - Forgot password form
- `resources/views/pharmacist/auth/reset-password.blade.php` - Reset password form

#### User Views (Existing)
- `resources/views/auth/forgot-password.blade.php` - Forgot password form
- `resources/views/auth/reset-password.blade.php` - Reset password form

### 7. Login Form Updates

Added "Forgot Password?" links to all login forms:
- User login: `{{ route('password.request') }}`
- Admin login: `{{ route('admin.password.request') }}`
- Pharmacist login: `{{ route('pharmacist.password.request') }}`

## Usage

### For Users
1. Visit `/forgot-password`
2. Enter email address
3. Receive reset link via email
4. Click link to reset password

### For Admins
1. Visit `/admin/forgot-password`
2. Enter email address
3. Receive reset link via email
4. Click link to reset password

### For Pharmacists
1. Visit `/pharmacist/forgot-password`
2. Enter email address
3. Receive reset link via email
4. Click link to reset password

## Database

The system uses a single `password_reset_tokens` table for all user types, with the email as the primary key and a token for verification.

## Security Features

- Tokens expire after 60 minutes
- Throttling prevents abuse (60 seconds between requests)
- Secure token generation
- Email verification required
- Password confirmation required

## Mail Configuration

Ensure your mail configuration is properly set up in `.env`:
```env
MAIL_MAILER=smtp
MAIL_HOST=your-smtp-host
MAIL_PORT=587
MAIL_USERNAME=your-username
MAIL_PASSWORD=your-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@yourapp.com
MAIL_FROM_NAME="${APP_NAME}"
```

For development, you can use the `log` driver to write emails to the log file instead of sending them. 