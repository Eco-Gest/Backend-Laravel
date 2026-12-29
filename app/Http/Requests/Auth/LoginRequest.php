<?php

declare(strict_types=1);

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

/** Pas de validation : des identifiants absents ou invalides donnent la même erreur 400. */
final class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, list<string>> */
    public function rules(): array
    {
        return [];
    }

    public function email(): ?string
    {
        return is_string($this->input('email')) ? $this->input('email') : null;
    }

    public function password(): ?string
    {
        return is_string($this->input('password')) ? $this->input('password') : null;
    }
}
