<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Default Country Code
    |--------------------------------------------------------------------------
    |
    | This option controls the default country code used for phone number
    | validation. You can set it to null to allow any country, or specify
    | a country code (e.g., 'SA' for Saudi Arabia, 'US' for United States).
    |
    | Example: 'SA', 'US', 'GB', etc.
    |
    */
    'default_country' => null,

    /*
    |--------------------------------------------------------------------------
    | Validation Rules
    |--------------------------------------------------------------------------
    |
    | Configure validation behavior for phone numbers.
    |
    */
    'validation' => [
        /*
         | Require numbers to be in E164 format without + sign
         | (digits only: country code + phone number)
         */
        'strict_format' => true,
    ],
];
