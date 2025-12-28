<?php
declare(strict_types=1);

namespace App\Services;

final class ValidationService
{
    /**
     * Retorna un array d'errors. Si és buit => OK.
     */
    public static function validatePassword(string $password): array
    {
        $errors = [];

        // Lògica “complexa” explicada:
        // - Fem comprovacions separades per poder donar missatges útils a l’usuari
        // - Regex per majúscula, número i caràcter especial
        if (mb_strlen($password) < 8) {
            $errors[] = 'La contrasenya ha de tenir mínim 8 caràcters.';
        }
        if (!preg_match('/[A-Z]/', $password)) {
            $errors[] = 'La contrasenya ha de contenir almenys 1 majúscula.';
        }
        if (!preg_match('/\d/', $password)) {
            $errors[] = 'La contrasenya ha de contenir almenys 1 número.';
        }
        if (!preg_match('/[^a-zA-Z0-9]/', $password)) {
            $errors[] = 'La contrasenya ha de contenir almenys 1 caràcter especial.';
        }

        return $errors;
    }
}
