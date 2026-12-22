<?php

declare(strict_types=1);

namespace App\Helpers;

class Validator
{
    public static function isValidCpf(string $cpf): bool
    {
        $digits = preg_replace('/\D+/', '', $cpf);
        if (strlen($digits) !== 11 || preg_match('/^(\d)\1{10}$/', $digits)) {
            return false;
        }

        for ($t = 9; $t < 11; $t++) {
            $sum = 0;
            for ($c = 0; $c < $t; $c++) {
                $sum += (int) $digits[$c] * (($t + 1) - $c);
            }
            $d = ((10 * $sum) % 11) % 10;
            if ((int) $digits[$c] !== $d) {
                return false;
            }
        }

        return true;
    }
}