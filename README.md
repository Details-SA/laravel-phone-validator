# Laravel Phone Validator

A Laravel package for validating phone numbers using Google's libphonenumber library. This package provides a custom validation rule that ensures phone numbers are provided in a strict format: digits only (country code + phone number), without `+`, spaces, or any special characters.

## Features

- ✅ Validates phone numbers using Google's libphonenumber
- ✅ Strict format validation (digits only: country code followed by phone number)
- ✅ Country-specific validation support
- ✅ Multi-language error messages (English & Arabic)
- ✅ Auto-publishable config and translation files
- ✅ Works with Laravel's validation system
- ✅ Comprehensive PHPUnit tests for KSA numbers

## Requirements

- PHP 8.1 or higher
- Laravel 10.x or 11.x

## Installation

Install the package via Composer:

```bash
composer require detailssa/laravel-phone-validator
```

The package will automatically register its service provider through Laravel's package discovery.

## Publishing Assets

### Publish Config File

```bash
php artisan vendor:publish --tag=phone-validator-config
```

### Publish Translation Files

```bash
php artisan vendor:publish --tag=phone-validator-lang
```

### Publish All

```bash
php artisan vendor:publish --provider="DetailsSA\LaravelPhoneValidator\Providers\PhoneValidatorServiceProvider"
```

## Usage

### Basic Usage

The phone number must be provided in the format: **country code + phone number** (digits only).

Example: `966590569908` (for Saudi Arabia)

#### In Controller Request Validation

```php
use Illuminate\Http\Request;

public function store(Request $request)
{
    $validated = $request->validate([
        'phone' => 'required|phone:SA', // Validates as Saudi Arabia phone number
    ]);

    // Your logic here
}
```

#### Using the Rule Class

```php
use DetailsSA\LaravelPhoneValidator\Rules\Phone;

$request->validate([
    'phone' => ['required', new Phone('SA')], // Country code: SA (Saudi Arabia)
]);
```

#### Without Country Restriction

```php
// Validates any valid phone number from any country
$request->validate([
    'phone' => ['required', new Phone()],
]);

// Or using string syntax
$request->validate([
    'phone' => 'required|phone',
]);
```

### Format Requirements

✅ **Valid format:**
- `966590569908` (Country code 966 for KSA + phone number)
- `971501234567` (Country code 971 for UAE + phone number)

❌ **Invalid formats:**
- `+966590569908` (contains `+`)
- `966 59 056 9908` (contains spaces)
- `966-590569908` (contains dashes)
- `(966)590569908` (contains parentheses)
- `966.590.569.908` (contains dots)

### Examples for Saudi Arabia (KSA)

```php
// Valid KSA numbers
'966590569908'  // STC Mobile
'966501234567'  // STC Mobile
'966551234567'  // Mobily
'966581234567'  // Zain
'966112345678'  // Riyadh Landline

// Using in validation
$request->validate([
    'mobile' => 'required|phone:SA',
    'landline' => 'nullable|phone:SA',
]);
```

### Supported Country Codes

The package uses ISO 3166-1 alpha-2 country codes:

- `SA` - Saudi Arabia
- `AE` - United Arab Emirates
- `EG` - Egypt
- `US` - United States
- `GB` - United Kingdom
- And all other ISO country codes...

## Error Messages

The package provides error messages in both English and Arabic:

### English
- "The phone must be a valid phone number."
- "The phone must contain only digits (country code followed by phone number, without +, spaces, or special characters)."
- "The phone must be a valid SA phone number."

### Arabic
- "يجب أن يكون phone رقم هاتف صالح."
- "يجب أن يحتوي phone على أرقام فقط (رمز الدولة متبوعًا برقم الهاتف، بدون +، مسافات، أو أحرف خاصة)."
- "يجب أن يكون phone رقم هاتف صالح لـ SA."

### Customizing Error Messages

You can customize the error messages by publishing the translation files:

```bash
php artisan vendor:publish --tag=phone-validator-lang
```

Then edit the files in `lang/vendor/phone-validator/`.

## Configuration

After publishing the config file, you can customize the package behavior in `config/phone-validator.php`:

```php
return [
    'default_country' => null, // Set default country code (e.g., 'SA')

    'validation' => [
        'strict_format' => true, // Require digits only format
    ],
];
```

## Testing

The package includes comprehensive PHPUnit tests for KSA phone numbers:

```bash
composer install
./vendor/bin/phpunit
```

### Test Coverage

- ✅ Valid KSA mobile numbers (STC, Mobily, Zain)
- ✅ Valid KSA landline numbers (all major cities)
- ✅ Invalid formats (with +, spaces, dashes, etc.)
- ✅ Invalid KSA numbers
- ✅ Non-KSA numbers (when country is restricted)
- ✅ International numbers (when no country restriction)
- ✅ Integration with Laravel's validator

## Example Usage in Form Request

```php
<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use DetailsSA\LaravelPhoneValidator\Rules\Phone;

class UserRegistrationRequest extends FormRequest
{
    public function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'phone' => ['required', new Phone('SA')],
            // Or use string syntax:
            // 'phone' => 'required|phone:SA',
        ];
    }

    public function messages()
    {
        return [
            'phone.required' => 'Phone number is required',
        ];
    }
}
```

## API Example

```php
Route::post('/register', function (Request $request) {
    $request->validate([
        'phone' => 'required|phone:SA',
    ]);

    // Store user with validated phone number
    User::create([
        'phone' => $request->phone, // Already validated: 966590569908
    ]);

    return response()->json(['message' => 'User registered successfully']);
});
```

## License

The MIT License (MIT). Please see [License File](LICENSE.md) for more information.

## Credits

- [Details-SA](https://github.com/Details-SA)
- Uses [libphonenumber-for-php](https://github.com/giggsey/libphonenumber-for-php)

## Support

If you discover any issues, please open an issue on [GitHub](https://github.com/Details-SA/laravel-phone-validator/issues).
