<?php

namespace Esolutions\Peru\Validators;

class RucValidator
{
    public static function validate(string $ruc): array
    {
        $ruc = trim($ruc);

        if (strlen($ruc) !== 11) {
            return ['success' => false, 'message' => 'El RUC es incorrecto'];
        }

        if (!preg_match('/^[0-9]+$/', $ruc)) {
            return ['success' => false, 'message' => 'El RUC es incorrecto'];
        }

        $suma = 0;
        $x    = 6;
        for ($i = 0; $i < 10; $i++) {
            if ($i === 4) $x = 8;
            $x--;
            $suma += (int) $ruc[$i] * $x;
        }

        $resto = 11 - ($suma % 11);
        if ($resto >= 10) $resto -= 10;

        if ($resto == (int) $ruc[10]) {
            return ['success' => true];
        }

        return ['success' => false, 'message' => 'El RUC es incorrecto'];
    }
}
