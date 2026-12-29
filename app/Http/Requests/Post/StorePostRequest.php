<?php

declare(strict_types=1);

namespace App\Http\Requests\Post;

use App\Services\DTO\Input\CreatePostInput;
use Illuminate\Foundation\Http\FormRequest;

final class StorePostRequest extends FormRequest
{
    use ReadsTagLabels;

    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, list<string>> */
    public function rules(): array
    {
        return (new PostRules())->rules([
            'category_id' => ['required', 'integer'],
            'type' => ['required', 'string', 'max:255'],
            'level' => ['required', 'string', 'max:255'],
        ]);
    }

    public function toDto(): CreatePostInput
    {
        return new CreatePostInput(
            authorId: (int) $this->user()?->getAuthIdentifier(),
            categoryId: $this->integer('category_id'),
            type: $this->string('type')->value(),
            level: $this->string('level')->value(),
            title: $this->nullableString('title'),
            description: $this->nullableString('description'),
            position: $this->nullableString('position'),
            startDate: $this->nullableString('start_date'),
            endDate: $this->nullableString('end_date'),
            tags: $this->tagLabels($this),
        );
    }

    private function nullableString(string $key): ?string
    {
        $value = $this->validated($key);

        return $value === null ? null : (string) $value;
    }
}
