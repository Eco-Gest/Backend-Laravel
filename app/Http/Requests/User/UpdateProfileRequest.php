<?php

declare(strict_types=1);

namespace App\Http\Requests\User;

use App\Services\DTO\Input\UpdateProfileInput;
use Illuminate\Foundation\Http\FormRequest;

final class UpdateProfileRequest extends FormRequest
{
    /** Champs modifiables ; `badge_id` est validé mais ignoré (calculé par le serveur, écart E-09). */
    private const EDITABLE = ['email', 'username', 'birthdate', 'biography', 'position', 'is_private'];

    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, list<string>> */
    public function rules(): array
    {
        return [
            'email' => ['nullable', 'string', 'email'],
            'username' => ['nullable', 'string', 'max:255'],
            'badge_id' => ['nullable', 'integer'],
            'birthdate' => ['nullable', 'date'],
            'biography' => ['nullable', 'string'],
            'position' => ['nullable', 'string', 'max:255'],
            'is_private' => ['nullable', 'boolean'],
        ];
    }

    public function toDto(): UpdateProfileInput
    {
        /** @var array{email?: string|null, username?: string|null, birthdate?: string|null, biography?: string|null, position?: string|null, is_private?: bool|null} $attributes */
        $attributes = $this->safe()->only(self::EDITABLE);
        if (isset($attributes['is_private'])) {
            $attributes['is_private'] = $this->boolean('is_private');
        }

        return new UpdateProfileInput((int) $this->user()?->getAuthIdentifier(), $attributes);
    }
}
