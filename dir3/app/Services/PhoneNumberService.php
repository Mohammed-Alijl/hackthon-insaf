<?php

namespace App\Services;

use App\Enums\ReportStatus;
use App\Models\PhoneNumber;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Validation\ValidationException;

final class PhoneNumberService
{
    public function normalize(string $phone, ?string $country = null): string
    {
        $number = strtr($phone, array_combine(
            mb_str_split('٠١٢٣٤٥٦٧٨٩۰۱۲۳۴۵۶۷۸۹'),
            str_split('01234567890123456789')
        ));
        $number = preg_replace('/[\p{Zs}()\x{200e}\x{200f}-]/u', '', $number) ?? '';
        $number = preg_replace('/^00/', '+', $number);

        if (! str_starts_with($number, '+')) {
            if (! in_array($country, ['970', '+970', '972', '+972'], true)) {
                throw ValidationException::withMessages(['country' => 'اختر مقدمة الدولة للرقم المحلي.']);
            }

            $number = '+'.ltrim($country, '+').preg_replace('/^0/', '', $number);
        }

        // Keep the explicit international prefix, including when the selector differs.
        if (! preg_match('/^\+97[02](?:[57][0-9]{8}|[23489][0-9]{7})$/D', $number)) {
            throw ValidationException::withMessages(['phone' => 'أدخل رقمًا صحيحًا بمقدمة ‎+970 أو ‎+972.']);
        }

        return $number;
    }

    public function lookupHash(string $phone, ?string $country = null): string
    {
        return hash_hmac('sha256', 'dir3:phone:v1:'.$this->normalize($phone, $country), Crypt::getKey());
    }

    public function findOrCreate(string $phone, ?string $country = null): PhoneNumber
    {
        $normalized = $this->normalize($phone, $country);

        return PhoneNumber::firstOrCreate(
            ['phone_lookup_hash' => $this->lookupHash($normalized)],
            ['phone_encrypted' => $normalized]
        );
    }

    public function hasActiveWarning(string $phone, ?string $country = null): bool
    {
        return PhoneNumber::where('phone_lookup_hash', $this->lookupHash($phone, $country))
            ->whereHas('reports', fn (Builder $reports) => $reports
                ->where('status', ReportStatus::Approved->value)
                ->where(fn (Builder $expiry) => $expiry
                    ->whereNull('warning_expires_at')
                    ->orWhere('warning_expires_at', '>', now())))
            ->exists();
    }
}
