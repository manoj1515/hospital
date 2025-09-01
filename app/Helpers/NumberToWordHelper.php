<?php

namespace App\Helpers;

class NumberToWordHelper
{
    public static function convertToIndianCurrency($number)
    {
        $no = floor($number);
        $decimal = round($number - $no, 2) * 100;
        $hundred = null;
        $digits_1 = strlen($no);
        $i = 0;
        $str = [];
        $words = [
            '', 'One', 'Two', 'Three', 'Four', 'Five', 'Six',
            'Seven', 'Eight', 'Nine', 'Ten', 'Eleven', 'Twelve',
            'Thirteen', 'Fourteen', 'Fifteen', 'Sixteen', 'Seventeen',
            'Eighteen', 'Nineteen'
        ];
        $digits = ['', 'Hundred', 'Thousand', 'Lakh', 'Crore'];
        $divider = [ '', 100, 10, 100, 100 ];
        while ($i < $digits_1) {
            $divider_index = ($i == 2) ? 1 : (($i > 2) ? ($i - 2) : $i);
            $number_part = $no % $divider[$divider_index + 1];
            $no = (int)($no / $divider[$divider_index + 1]);
            $i += $divider_index + 1;
            if ($number_part) {
                $plural = (count($str) && $number_part > 9) ? 's' : null;
                $str [] = ($number_part < 21) ? $words[$number_part] . ' ' . $digits[$divider_index] . $plural
                    : $words[(int)($number_part / 10)] . ' ' . $words[$number_part % 10] . ' ' . $digits[$divider_index] . $plural;
            } else {
                $str [] = null;
            }
        }

        $rupees = implode(' ', array_reverse($str));
        $paise = ($decimal) ? "and " . $words[$decimal / 10] . " " . $words[$decimal % 10] . " Paise" : '';
        return ucwords(trim($rupees)) . ' Rupees ' . $paise . ' Only';
    }
}
