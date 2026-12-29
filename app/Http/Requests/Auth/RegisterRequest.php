<?php

declare(strict_types=1);

namespace App\Http\Requests\Auth;

use App\Services\DTO\Input\RegisterInput;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\JsonResponse;
use Override;

/**
 * Les contrôles s'arrêtent à la première erreur, dans l'ordre e-mail, pseudo, mot de passe, et
 * renvoient le message et le code du contrat d'API (400 format invalide, 409 déjà utilisé).
 */
final class RegisterRequest extends FormRequest
{
    /** @var bool */
    protected $stopOnFirstFailure = true;

    private const ERRORS = [
        'email' => [400, 'Email format is invalid.'],
        'email.Unique' => [409, 'Email already used.'],
        'username' => [400, 'Username format is invalid (it musts contain between 5 & 29 characters).'],
        'username.Unique' => [409, 'Username already used.'],
        'password' => [400, 'Password format is invalid.'],
    ];

    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, list<string>> */
    public function rules(): array
    {
        return [
            'email' => ['bail', 'required', 'email', 'unique:users,email'],
            'username' => ['bail', 'required', 'string', 'min:5', 'max:29', 'unique:users,username'],
            'password' => ['bail', ...PasswordRules::STRONG],
        ];
    }

    public function toDto(): RegisterInput
    {
        return new RegisterInput(
            email: $this->string('email')->value(),
            username: $this->string('username')->value(),
            password: $this->string('password')->value(),
        );
    }

    #[Override]
    protected function failedValidation(Validator $validator): never
    {
        $failed = $validator->failed();
        $field = (string) array_key_first($failed);
        $rule = (string) array_key_first($failed[$field] ?? []);
        [$status, $message] = self::ERRORS[$field . '.' . $rule] ?? self::ERRORS[$field] ?? [400, 'Bad Request'];

        throw new HttpResponseException(new JsonResponse(['message' => $message], $status));
    }
}
