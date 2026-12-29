<?php

declare(strict_types=1);

namespace App\Http\Requests\Auth;

use App\Services\DTO\Input\ResetPasswordInput;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\JsonResponse;
use Override;

/** Un e-mail absent ou inconnu donne 404 avant toute autre vérification. */
final class ResetPasswordRequest extends FormRequest
{
    use FailsWithStatusInBody {
        failedValidation as failWithStatusInBody;
    }

    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, list<string>> */
    public function rules(): array
    {
        return [
            'token' => ['required', 'string'],
            'email' => ['bail', 'required', 'exists:users,email', 'email'],
            'password' => PasswordRules::STRONG,
            'confirm_password' => ['required', 'same:password'],
        ];
    }

    public function toDto(): ResetPasswordInput
    {
        return new ResetPasswordInput(
            email: $this->string('email')->value(),
            token: $this->string('token')->value(),
            password: $this->string('password')->value(),
        );
    }

    #[Override]
    protected function failedValidation(Validator $validator): never
    {
        $emailFailures = $validator->failed()['email'] ?? [];
        if (isset($emailFailures['Required']) || isset($emailFailures['Exists'])) {
            throw new HttpResponseException(new JsonResponse(['message' => 'Not Found'], 404));
        }

        $this->failWithStatusInBody($validator);
    }
}
