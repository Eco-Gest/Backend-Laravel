<?php

declare(strict_types=1);

namespace App\Http\Requests\Post;

use Illuminate\Foundation\Http\FormRequest;

/** Libellés des tags envoyés (`tags[].label`), null si la liste n'est pas envoyée. */
trait ReadsTagLabels
{
    /** @return list<string>|null */
    private function tagLabels(FormRequest $request): ?array
    {
        $tags = $request->validated('tags');
        if (! is_array($tags)) {
            return null;
        }

        return array_values(array_map(static fn(array $tag): string => (string) $tag['label'], $tags));
    }
}
