<?php

declare(strict_types=1);

namespace App\Http\Requests\Auth;

use App\Services\DTO\Input\ChangePasswordInput;
use Illuminate\Foundation\Http\FormRequest;

final class ChangePasswordRequest extends FormRequest
{
    use FailsWithStatusInBody;

    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, list<string>> */
    public function rules(): array
    {
        return [
            'old_password' => ['required'],
            'new_password' => PasswordRules::STRONG,
            'confirm_password' => ['required', 'same:new_password'],
        ];
    }

    public function toDto(): ChangePasswordInput
    {
        return new ChangePasswordInput(
            actorId: (int) $this->user()?->getAuthIdentifier(),
            oldPassword: $this->string('old_password')->value(),
            newPassword: $this->string('new_password')->value(),
        );
    }
}
