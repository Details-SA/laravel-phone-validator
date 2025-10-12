<?php

namespace DetailsSA\LaravelPhoneValidator\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Validator;
use DetailsSA\LaravelPhoneValidator\Rules\Phone;

class PhoneValidatorServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__ . '/../../config/phone-validator.php',
            'phone-validator'
        );
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // Publish config
        $this->publishes([
            __DIR__ . '/../../config/phone-validator.php' => config_path('phone-validator.php'),
        ], 'phone-validator-config');

        // Publish translations
        $this->publishes([
            __DIR__ . '/../../lang' => lang_path('vendor/phone-validator'),
        ], 'phone-validator-lang');

        // Load translations
        $this->loadTranslationsFrom(__DIR__ . '/../../lang', 'phone-validator');

        // Register custom validation rule
        Validator::extend('phone', function ($attribute, $value, $parameters, $validator) {
            $countryCode = $parameters[0] ?? null;
            $rule = new Phone($countryCode);

            return $rule->passes($attribute, $value);
        });

        // Register custom validation message
        Validator::replacer('phone', function ($message, $attribute, $rule, $parameters) {
            $countryCode = $parameters[0] ?? null;
            return trans('phone-validator::validation.phone', [
                'attribute' => $attribute,
                'country' => $countryCode
            ]);
        });
    }
}
