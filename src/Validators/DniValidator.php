<?php

namespace Esolutions\Peru\Validators;

class DniValidator
{
    public static function validate(string $dni): array
    {
        if (!preg_match('/^\d{8}(?:[-\s]\d{4})?$/', $dni)) {
            return ['success' => false, 'message' => 'El DNI es incorrecto'];
        }

        return ['success' => true];
    }
}
