<?php

namespace App\Rules;

use App\Support\ContactDetector;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * Menolak teks yang memuat nomor telepon, email, tautan, atau akun media sosial.
 *
 * Pemakaian: 'bio' => ['nullable', 'string', 'max:1500', new NoContactInfo]
 */
class NoContactInfo implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value) || $value === '') {
            return;
        }

        $found = ContactDetector::find($value);

        if ($found !== null) {
            $fail("Kolom :attribute tidak boleh memuat {$found}. Komunikasi dan pembayaran dilakukan lewat LokaMentor.");
        }
    }
}
