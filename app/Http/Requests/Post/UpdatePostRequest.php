<?php

declare(strict_types=1);

namespace App\Http\Requests\Post;

use App\Services\DTO\Input\UpdatePostInput;
use Illuminate\Foundation\Http\FormRequest;

final class UpdatePostRequest extends FormRequest
{
    use ReadsTagLabels;

    /** Champs modifiables ; `image` passe par l'envoi d'image (seul l'auteur peut la changer). */
    private const EDITABLE = ['category_id', 'title', 'description', 'position', 'type', 'level', 'start_date', 'end_date'];

    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, list<string>> */
    public function rules(): array
    {
        return (new PostRules())->rules([
            'category_id' => ['required', 'integer'],
            // Validée mais ignorée : l'image se change par l'envoi d'image, réservé à l'auteur
            'image' => ['nullable', 'string', 'max:255'],
            'type' => ['string', 'max:255'],
            'level' => ['string', 'max:255'],
        ]);
    }

    public function toDto(int $postId): UpdatePostInput
    {
        /** @var array{category_id: int, title?: string|null, description?: string|null, position?: string|null, type?: string, level?: string, start_date?: string|null, end_date?: string|null} $attributes */
        $attributes = ['category_id' => $this->integer('category_id')] + $this->safe()->only(self::EDITABLE);

        return new UpdatePostInput(
            actorId: (int) $this->user()?->getAuthIdentifier(),
            postId: $postId,
            attributes: $attributes,
            tags: $this->tagLabels($this),
        );
    }
}
