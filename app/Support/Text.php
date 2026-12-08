<?php

namespace App\Support;

class Text
{
    /**
     * Русская форма слова для числа: 1 модель, 2 модели, 5 моделей.
     *
     * @param  array{0: string, 1: string, 2: string}  $forms
     */
    public static function plural(int $number, array $forms): string
    {
        $abs = abs($number) % 100;
        $last = $abs % 10;

        if ($abs > 10 && $abs < 20) {
            return $forms[2];
        }

        if ($last > 1 && $last < 5) {
            return $forms[1];
        }

        if ($last === 1) {
            return $forms[0];
        }

        return $forms[2];
    }
}
