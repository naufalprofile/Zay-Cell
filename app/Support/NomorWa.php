<?php

namespace App\Support;

/**
 * Helper reusable untuk sanitasi, normalisasi, dan aturan validasi nomor WhatsApp.
 */
class NomorWa
{
    /**
     * Membersihkan dan menstandarkan nomor WhatsApp menjadi format +62...
     */
    public static function normalisasi(?string $nomor): string
    {
        $bersih = preg_replace('/[^0-9+]/', '', (string) $nomor);

        if ($bersih === '') {
            return '';
        }

        if (str_starts_with($bersih, '0')) {
            return '+62' . substr($bersih, 1);
        }

        if (str_starts_with($bersih, '62')) {
            return '+' . $bersih;
        }

        if (!str_starts_with($bersih, '+62')) {
            return '+62' . ltrim($bersih, '+');
        }

        return $bersih;
    }

    /**
     * Aturan validasi standar nomor WhatsApp Indonesia (+628...).
     *
     * @return array<int, string>
     */
    public static function rules(bool $unique = false): array
    {
        $rules = [
            'required',
            'string',
            'regex:/^\+628[0-9]{6,13}$/',
        ];

        if ($unique) {
            $rules[] = 'unique:pengguna,nomor_wa';
        }

        return $rules;
    }
}
