<?php

declare(strict_types=1);

namespace App\Http\Requests\Auth;

/** Règle de mot de passe commune : 8 caractères dont minuscule, majuscule, chiffre et caractère spécial. */
final class PasswordRules
{
    public const STRONG = ['required', 'min:8', 'regex:/^.*(?=.{8,})(?=.*\d)(?=.*[a-z])(?=.*[A-Z])(?=.*\W).*$/'];
}
