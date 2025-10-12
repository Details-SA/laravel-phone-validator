<?php

namespace DetailsSA\LaravelPhoneValidator\Rules;

use Illuminate\Contracts\Validation\Rule;
use libphonenumber\PhoneNumberUtil;
use libphonenumber\PhoneNumberFormat;
use libphonenumber\NumberParseException;

class Phone implements Rule
{
    protected ?string $countryCode;
    protected string $errorMessage;

    /**
     * Create a new rule instance.
     *
     * @param string|null $countryCode The ISO 3166-1 alpha-2 country code (e.g., 'SA' for Saudi Arabia)
     */
    public function __construct(?string $countryCode = null)
    {
        $this->countryCode = $countryCode ? strtoupper($countryCode) : null;
    }

    /**
     * Determine if the validation rule passes.
     *
     * @param string $attribute
     * @param mixed $value
     * @return bool
     */
    public function passes($attribute, $value): bool
    {
        // Check if value is a string
        if (!is_string($value)) {
            $this->errorMessage = trans('phone-validator::validation.phone_invalid_format');
            return false;
        }

        // Check for any invalid characters (only digits allowed)
        if (!preg_match('/^\d+$/', $value)) {
            $this->errorMessage = trans('phone-validator::validation.phone_invalid_format');
            return false;
        }

        // Value must not contain +, spaces, or special characters
        if (preg_match('/[\+\s\-\(\)\.]/u', $value)) {
            $this->errorMessage = trans('phone-validator::validation.phone_invalid_format');
            return false;
        }

        try {
            $phoneUtil = PhoneNumberUtil::getInstance();

            // Parse the number with + prefix for libphonenumber
            $phoneNumber = $phoneUtil->parse('+' . $value, null);

            // Validate the number
            if (!$phoneUtil->isValidNumber($phoneNumber)) {
                $this->errorMessage = trans('phone-validator::validation.phone_invalid');
                return false;
            }

            // If country code is specified, validate against it
            if ($this->countryCode !== null) {
                $numberRegion = $phoneUtil->getRegionCodeForNumber($phoneNumber);

                if ($numberRegion !== $this->countryCode) {
                    $this->errorMessage = trans('phone-validator::validation.phone_country_mismatch', [
                        'country' => $this->countryCode
                    ]);
                    return false;
                }
            }

            return true;
        } catch (NumberParseException $e) {
            $this->errorMessage = trans('phone-validator::validation.phone_invalid');
            return false;
        }
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message(): string
    {
        return $this->errorMessage ?? trans('phone-validator::validation.phone_invalid');
    }
}
