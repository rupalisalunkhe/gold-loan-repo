<?php

if (!function_exists('number_to_words')) {
    function number_to_words($number)
    {
        $number = (int) $number;

        if ($number === 0) {
            return 'zero';
        }

        $units = [
            '', 'one', 'two', 'three', 'four', 'five', 'six', 'seven', 'eight', 'nine', 'ten',
            'eleven', 'twelve', 'thirteen', 'fourteen', 'fifteen', 'sixteen', 'seventeen', 'eighteen', 'nineteen'
        ];

        $tens = [
            '', '', 'twenty', 'thirty', 'forty', 'fifty', 'sixty', 'seventy', 'eighty', 'ninety'
        ];

        $output = '';

        if ($number >= 10000000) {
            $output .= number_to_words(intdiv($number, 10000000)) . ' crore ';
            $number %= 10000000;
        }

        if ($number >= 100000) {
            $output .= number_to_words(intdiv($number, 100000)) . ' lakh ';
            $number %= 100000;
        }

        if ($number >= 1000) {
            $output .= number_to_words(intdiv($number, 1000)) . ' thousand ';
            $number %= 1000;
        }

        if ($number >= 100) {
            $output .= $units[intdiv($number, 100)] . ' hundred ';
            $number %= 100;
        }

        if ($number > 0) {
            if ($number < 20) {
                $output .= $units[$number];
            } else {
                $output .= $tens[intdiv($number, 10)] . ' ' . $units[$number % 10];
            }
        }

        return trim($output);
    }
}

if (!function_exists('numberToWords')) {
    function numberToWords($number)
    {
        return ucwords(number_to_words($number));
    }
}
