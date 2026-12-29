<?php

declare(strict_types=1);

namespace App\Http\Requests\Post;

/**
 * Règles de validation d'une publication. L'ordre des champs est celui du contrat d'API (Scribe déduit
 * l'ordre des paramètres de ces règles).
 */
final class PostRules
{
    /**
     * @param array<string, list<string>> $specific règles propres à la création ou à la modification
     * @return array<string, list<string>>
     */
    public function rules(array $specific): array
    {
        return [
            'category_id' => $specific['category_id'],
            'tags' => ['nullable', 'array'],
            'tags.*.label' => ['required', 'string'],
            'title' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            ...array_intersect_key($specific, ['image' => true]),
            'position' => ['nullable', 'string', 'max:255'],
            'type' => $specific['type'],
            'level' => $specific['level'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        ];
    }
}
