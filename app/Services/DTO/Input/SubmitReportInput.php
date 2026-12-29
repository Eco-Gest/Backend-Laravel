<?php

declare(strict_types=1);

namespace App\Services\DTO\Input;

/**
 * DTO : un paramètre de constructeur par champ.
 *
 * @SuppressWarnings("PHPMD.ExcessiveParameterList")
 */
final readonly class SubmitReportInput
{
    public function __construct(
        public int $postId,
        public string $title,
        public int $authorId,
        public string $result,
        public ?string $content,
    ) {}

    /**
     * Données attendues par le gabarit du mail de signalement.
     *
     * @return array{ID: int, title: string, authorID: int, result: string, content: string|null}
     */
    public function toMailData(): array
    {
        return [
            'ID' => $this->postId,
            'title' => $this->title,
            'authorID' => $this->authorId,
            'result' => $this->result,
            'content' => $this->content,
        ];
    }
}
