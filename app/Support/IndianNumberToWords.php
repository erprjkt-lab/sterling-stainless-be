<?php

namespace App\Support;

// Converts a rupee amount into words using the Indian numbering system
// (lakh/crore) for invoice/voucher printouts, e.g. 118000 -> "ONE LAKH
// EIGHTEEN THOUSAND RUPEES ONLY".
class IndianNumberToWords
{
    protected static array $ones = [
        '', 'One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven', 'Eight', 'Nine',
        'Ten', 'Eleven', 'Twelve', 'Thirteen', 'Fourteen', 'Fifteen', 'Sixteen',
        'Seventeen', 'Eighteen', 'Nineteen',
    ];

    protected static array $tens = [
        '', '', 'Twenty', 'Thirty', 'Forty', 'Fifty', 'Sixty', 'Seventy', 'Eighty', 'Ninety',
    ];

    public static function convert(float $amount): string
    {
        $rupees = (int) floor($amount);
        $paise = (int) round(($amount - $rupees) * 100);

        $words = $rupees > 0 ? self::convertInteger($rupees).' Rupees' : 'Zero Rupees';

        if ($paise > 0) {
            $words .= ' and '.self::convertInteger($paise).' Paise';
        }

        return mb_strtoupper($words.' Only');
    }

    protected static function convertInteger(int $number): string
    {
        if ($number === 0) {
            return 'Zero';
        }

        $crore = intdiv($number, 10000000);
        $number %= 10000000;
        $lakh = intdiv($number, 100000);
        $number %= 100000;
        $thousand = intdiv($number, 1000);
        $number %= 1000;
        $hundred = intdiv($number, 100);
        $remainder = $number % 100;

        $parts = [];

        if ($crore > 0) {
            $parts[] = self::convertBelowThousand($crore).' Crore';
        }
        if ($lakh > 0) {
            $parts[] = self::convertBelowThousand($lakh).' Lakh';
        }
        if ($thousand > 0) {
            $parts[] = self::convertBelowThousand($thousand).' Thousand';
        }
        if ($hundred > 0) {
            $parts[] = self::$ones[$hundred].' Hundred';
        }
        if ($remainder > 0) {
            $parts[] = self::convertBelowHundred($remainder);
        }

        return implode(' ', $parts);
    }

    protected static function convertBelowThousand(int $number): string
    {
        $hundred = intdiv($number, 100);
        $remainder = $number % 100;

        $parts = [];
        if ($hundred > 0) {
            $parts[] = self::$ones[$hundred].' Hundred';
        }
        if ($remainder > 0) {
            $parts[] = self::convertBelowHundred($remainder);
        }

        return implode(' ', $parts);
    }

    protected static function convertBelowHundred(int $number): string
    {
        if ($number < 20) {
            return self::$ones[$number];
        }

        $tens = intdiv($number, 10);
        $ones = $number % 10;

        return trim(self::$tens[$tens].' '.($ones > 0 ? self::$ones[$ones] : ''));
    }
}
