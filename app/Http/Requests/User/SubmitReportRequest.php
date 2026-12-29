<?php

declare(strict_types=1);

namespace App\Http\Requests\User;

use App\Services\DTO\Input\SubmitReportInput;
use Illuminate\Foundation\Http\FormRequest;

final class SubmitReportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, list<string>> */
    public function rules(): array
    {
        return [
            'ID' => ['required', 'integer'],
            'title' => ['required', 'string'],
            'authorID' => ['required', 'integer'],
            'result' => ['required', 'string'],
            'content' => ['nullable', 'string'],
        ];
    }

    public function toDto(): SubmitReportInput
    {
        return new SubmitReportInput(
            postId: $this->integer('ID'),
            title: $this->string('title')->value(),
            authorId: $this->integer('authorID'),
            result: $this->string('result')->value(),
            content: $this->has('content') ? $this->string('content')->value() : null,
        );
    }
}
