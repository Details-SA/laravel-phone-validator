<?php

namespace DetailsSA\LaravelPhoneValidator\Tests;

use Orchestra\Testbench\TestCase;
use DetailsSA\LaravelPhoneValidator\Rules\Phone;
use DetailsSA\LaravelPhoneValidator\Providers\PhoneValidatorServiceProvider;
use Illuminate\Support\Facades\Validator;

class PhoneValidationTest extends TestCase
{
    protected function getPackageProviders($app)
    {
        return [PhoneValidatorServiceProvider::class];
    }

    /** @test */
    public function it_validates_correct_ksa_phone_numbers()
    {
        $validNumbers = [
            '966590569908',  // Mobile - STC
            '966501234567',  // Mobile - STC
            '966551234567',  // Mobile - Mobily
            '966561234567',  // Mobile - Zain
            '966581234567',  // Mobile - Zain
            '966591234567',  // Mobile - STC
            '966541234567',  // Mobile - Mobily
            '966531234567',  // Mobile - Mobily
            '966112345678',  // Landline - Riyadh
            '966126789012',  // Landline - Jeddah
            '966138901234',  // Landline - Eastern Province
        ];

        foreach ($validNumbers as $number) {
            $rule = new Phone('SA');
            $this->assertTrue(
                $rule->passes('phone', $number),
                "Failed to validate correct KSA number: {$number}"
            );
        }
    }

    /** @test */
    public function it_rejects_invalid_ksa_phone_numbers()
    {
        $invalidNumbers = [
            '966123',           // Too short
            '96612345678901',   // Too long
            '966999999999',     // Invalid area code
            '9661234567',       // Too short
            '123456789',        // No country code
            '00966501234567',   // Invalid format with 00
        ];

        foreach ($invalidNumbers as $number) {
            $rule = new Phone('SA');
            $this->assertFalse(
                $rule->passes('phone', $number),
                "Should have rejected invalid KSA number: {$number}"
            );
        }
    }

    /** @test */
    public function it_rejects_numbers_with_plus_sign()
    {
        $rule = new Phone('SA');
        $this->assertFalse($rule->passes('phone', '+966590569908'));
    }

    /** @test */
    public function it_rejects_numbers_with_spaces()
    {
        $rule = new Phone('SA');
        $this->assertFalse($rule->passes('phone', '966 59 056 9908'));
        $this->assertFalse($rule->passes('phone', '966 590569908'));
    }

    /** @test */
    public function it_rejects_numbers_with_dashes()
    {
        $rule = new Phone('SA');
        $this->assertFalse($rule->passes('phone', '966-590569908'));
        $this->assertFalse($rule->passes('phone', '966-59-0569908'));
    }

    /** @test */
    public function it_rejects_numbers_with_parentheses()
    {
        $rule = new Phone('SA');
        $this->assertFalse($rule->passes('phone', '(966)590569908'));
        $this->assertFalse($rule->passes('phone', '966(59)0569908'));
    }

    /** @test */
    public function it_rejects_numbers_with_dots()
    {
        $rule = new Phone('SA');
        $this->assertFalse($rule->passes('phone', '966.590.569.908'));
    }

    /** @test */
    public function it_rejects_non_numeric_characters()
    {
        $rule = new Phone('SA');
        $this->assertFalse($rule->passes('phone', '966590569908a'));
        $this->assertFalse($rule->passes('phone', '966abc569908'));
        $this->assertFalse($rule->passes('phone', '966@590569908'));
    }

    /** @test */
    public function it_validates_ksa_mobile_numbers_with_all_major_providers()
    {
        // STC prefixes: 50, 53, 55, 56, 59
        $stcNumbers = [
            '966500000000',
            '966530000000',
            '966550000000',
            '966560000000',
            '966590000000',
        ];

        // Mobily prefixes: 54, 56
        $mobilyNumbers = [
            '966540000000',
            '966560000000',
        ];

        // Zain prefixes: 58, 59
        $zainNumbers = [
            '966580000000',
            '966590000000',
        ];

        $allNumbers = array_merge($stcNumbers, $mobilyNumbers, $zainNumbers);

        foreach ($allNumbers as $number) {
            $rule = new Phone('SA');
            $this->assertTrue(
                $rule->passes('phone', $number),
                "Failed to validate KSA mobile number: {$number}"
            );
        }
    }

    /** @test */
    public function it_validates_ksa_landline_numbers_for_major_cities()
    {
        $landlineNumbers = [
            '966112345678',  // Riyadh (011)
            '966126789012',  // Jeddah/Makkah (012)
            '966138901234',  // Eastern Province (013)
            '966148901234',  // Madinah (014)
            '966163456789',  // Qassim (016)
            '966173456789',  // Hail (017)
        ];

        foreach ($landlineNumbers as $number) {
            $rule = new Phone('SA');
            $this->assertTrue(
                $rule->passes('phone', $number),
                "Failed to validate KSA landline number: {$number}"
            );
        }
    }

    /** @test */
    public function it_rejects_other_country_numbers_when_country_is_specified()
    {
        $nonKsaNumbers = [
            '971501234567',  // UAE
            '201234567890',  // Egypt
            '447700900000',  // UK
            '12025550123',   // USA
        ];

        foreach ($nonKsaNumbers as $number) {
            $rule = new Phone('SA');
            $this->assertFalse(
                $rule->passes('phone', $number),
                "Should have rejected non-KSA number: {$number}"
            );
        }
    }

    /** @test */
    public function it_validates_without_country_code_restriction()
    {
        $internationalNumbers = [
            '966590569908',  // KSA
            '971501234567',  // UAE
            '201234567890',  // Egypt
        ];

        foreach ($internationalNumbers as $number) {
            $rule = new Phone();  // No country code specified
            $result = $rule->passes('phone', $number);
            $this->assertTrue(
                $result,
                "Failed to validate international number: {$number}"
            );
        }
    }

    /** @test */
    public function it_works_with_laravel_validator()
    {
        $validator = Validator::make(
            ['phone' => '966590569908'],
            ['phone' => 'phone:SA']
        );

        $this->assertFalse($validator->fails());
    }

    /** @test */
    public function it_fails_with_laravel_validator_on_invalid_number()
    {
        $validator = Validator::make(
            ['phone' => '+966590569908'],
            ['phone' => 'phone:SA']
        );

        $this->assertTrue($validator->fails());
    }

    /** @test */
    public function it_returns_error_message()
    {
        $rule = new Phone('SA');
        $rule->passes('phone', 'invalid');
        $message = $rule->message();

        $this->assertIsString($message);
        $this->assertNotEmpty($message);
    }

    /** @test */
    public function it_validates_only_digits_format()
    {
        $rule = new Phone('SA');

        // Should pass - digits only
        $this->assertTrue($rule->passes('phone', '966590569908'));

        // Should fail - contains non-digits
        $this->assertFalse($rule->passes('phone', '+966590569908'));
        $this->assertFalse($rule->passes('phone', '966 590569908'));
        $this->assertFalse($rule->passes('phone', '966-590569908'));
        $this->assertFalse($rule->passes('phone', '(966)590569908'));
    }
}
