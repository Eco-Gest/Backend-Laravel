<?php

declare(strict_types=1);

namespace App\Http\Requests\Post;

use Illuminate\Foundation\Http\FormRequest;

/** Rejoindre un défi ou modifier sa participation : seul `is_completed` est accepté. */
final class ParticipationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, list<string>> */
    public function rules(): array
    {
        return ['is_completed' => ['boolean']];
    }

    public function isCompleted(): ?bool
    {
        return $this->has('is_completed') ? $this->boolean('is_completed') : null;
    }
}
