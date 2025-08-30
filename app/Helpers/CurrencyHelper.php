<?php

namespace App\Helpers;

class CurrencyHelper
{
    /**
     * Format amount to Malaysian Ringgit
     */
    public static function formatMYR(float|int|string $amount, bool $includeSymbol = true): string
    {
        $amount = (float) $amount;
        $formatted = number_format($amount, 2, '.', ',');
        
        return $includeSymbol ? "RM {$formatted}" : $formatted;
    }

    /**
     * Format amount in words (Bahasa Melayu)
     */
    public static function amountInWords(float|int|string $amount): string
    {
        $amount = (float) $amount;
        $ringgit = floor($amount);
        $sen = round(($amount - $ringgit) * 100);

        $words = '';
        
        if ($ringgit > 0) {
            $words .= self::convertNumberToWords($ringgit) . ' ringgit';
        }
        
        if ($sen > 0) {
            if ($ringgit > 0) {
                $words .= ' ';
            }
            $words .= self::convertNumberToWords($sen) . ' sen';
        }
        
        if ($amount == 0) {
            $words = 'sifar ringgit';
        }

        return ucfirst($words);
    }

    /**
     * Convert number to words in Bahasa Melayu
     */
    private static function convertNumberToWords(int $number): string
    {
        if ($number == 0) return 'sifar';

        $ones = [
            '', 'satu', 'dua', 'tiga', 'empat', 'lima', 'enam', 'tujuh', 'lapan', 'sembilan',
            'sepuluh', 'sebelas', 'dua belas', 'tiga belas', 'empat belas', 'lima belas',
            'enam belas', 'tujuh belas', 'lapan belas', 'sembilan belas'
        ];

        $tens = [
            '', '', 'dua puluh', 'tiga puluh', 'empat puluh', 'lima puluh',
            'enam puluh', 'tujuh puluh', 'lapan puluh', 'sembilan puluh'
        ];

        if ($number < 20) {
            return $ones[$number];
        } elseif ($number < 100) {
            $ten = intval($number / 10);
            $one = $number % 10;
            return $tens[$ten] . ($one > 0 ? ' ' . $ones[$one] : '');
        } elseif ($number < 1000) {
            $hundred = intval($number / 100);
            $remainder = $number % 100;
            $result = ($hundred == 1 ? 'seratus' : $ones[$hundred] . ' ratus');
            if ($remainder > 0) {
                $result .= ' ' . self::convertNumberToWords($remainder);
            }
            return $result;
        } elseif ($number < 1000000) {
            $thousand = intval($number / 1000);
            $remainder = $number % 1000;
            $result = ($thousand == 1 ? 'seribu' : self::convertNumberToWords($thousand) . ' ribu');
            if ($remainder > 0) {
                $result .= ' ' . self::convertNumberToWords($remainder);
            }
            return $result;
        } elseif ($number < 1000000000) {
            $million = intval($number / 1000000);
            $remainder = $number % 1000000;
            $result = self::convertNumberToWords($million) . ' juta';
            if ($remainder > 0) {
                $result .= ' ' . self::convertNumberToWords($remainder);
            }
            return $result;
        } else {
            return 'jumlah terlalu besar';
        }
    }

    /**
     * Parse Malaysian currency input
     */
    public static function parseMYR(string $input): float
    {
        // Remove RM symbol and spaces
        $cleaned = preg_replace('/[RM\s]/', '', $input);
        
        // Replace comma thousands separator
        $cleaned = str_replace(',', '', $cleaned);
        
        return (float) $cleaned;
    }

    /**
     * Calculate SST (6% for Malaysia)
     */
    public static function calculateSST(float $amount, float $rate = 6.0): array
    {
        $sstAmount = round($amount * ($rate / 100), 2);
        $totalWithSST = round($amount + $sstAmount, 2);

        return [
            'subtotal' => $amount,
            'sst_rate' => $rate,
            'sst_amount' => $sstAmount,
            'total_with_sst' => $totalWithSST,
            'formatted' => [
                'subtotal' => self::formatMYR($amount),
                'sst_amount' => self::formatMYR($sstAmount),
                'total' => self::formatMYR($totalWithSST)
            ]
        ];
    }

    /**
     * Format percentage in Bahasa Melayu
     */
    public static function formatPercentage(float $percentage, int $decimals = 1): string
    {
        return number_format($percentage, $decimals) . '%';
    }

    /**
     * Calculate discount amount and percentage
     */
    public static function calculateDiscount(float $originalPrice, float $discountedPrice): array
    {
        $discountAmount = $originalPrice - $discountedPrice;
        $discountPercentage = $originalPrice > 0 ? ($discountAmount / $originalPrice) * 100 : 0;

        return [
            'original_price' => $originalPrice,
            'discounted_price' => $discountedPrice,
            'discount_amount' => $discountAmount,
            'discount_percentage' => round($discountPercentage, 1),
            'formatted' => [
                'original_price' => self::formatMYR($originalPrice),
                'discounted_price' => self::formatMYR($discountedPrice),
                'discount_amount' => self::formatMYR($discountAmount),
                'discount_percentage' => self::formatPercentage($discountPercentage)
            ]
        ];
    }

    /**
     * Round to nearest 5 sen (Malaysian rounding)
     */
    public static function roundToNearestFiveSen(float $amount): float
    {
        // Malaysian rounding rule: round to nearest 5 sen
        $cents = round($amount * 100);
        $remainder = $cents % 5;
        
        if ($remainder < 3) {
            $roundedCents = $cents - $remainder;
        } else {
            $roundedCents = $cents + (5 - $remainder);
        }
        
        return $roundedCents / 100;
    }

    /**
     * Check if amount meets minimum payment threshold
     */
    public static function checkMinimumAmount(float $amount, float $minimum = 1.00): array
    {
        $meetsMinimum = $amount >= $minimum;
        
        return [
            'amount' => $amount,
            'minimum_required' => $minimum,
            'meets_minimum' => $meetsMinimum,
            'shortfall' => $meetsMinimum ? 0 : $minimum - $amount,
            'formatted' => [
                'amount' => self::formatMYR($amount),
                'minimum_required' => self::formatMYR($minimum),
                'shortfall' => self::formatMYR($meetsMinimum ? 0 : $minimum - $amount)
            ]
        ];
    }

    /**
     * Format price range
     */
    public static function formatPriceRange(float $minPrice, float $maxPrice): string
    {
        if ($minPrice == $maxPrice) {
            return self::formatMYR($minPrice);
        }
        
        return self::formatMYR($minPrice) . ' - ' . self::formatMYR($maxPrice);
    }

    /**
     * Calculate payment installments
     */
    public static function calculateInstallments(float $totalAmount, int $installments = 3): array
    {
        if ($installments <= 1) {
            return [
                [
                    'installment_number' => 1,
                    'amount' => $totalAmount,
                    'formatted_amount' => self::formatMYR($totalAmount)
                ]
            ];
        }

        $installmentAmount = round($totalAmount / $installments, 2);
        $lastInstallmentAmount = round($totalAmount - ($installmentAmount * ($installments - 1)), 2);

        $result = [];
        for ($i = 1; $i <= $installments; $i++) {
            $amount = ($i == $installments) ? $lastInstallmentAmount : $installmentAmount;
            $result[] = [
                'installment_number' => $i,
                'amount' => $amount,
                'formatted_amount' => self::formatMYR($amount)
            ];
        }

        return $result;
    }
}