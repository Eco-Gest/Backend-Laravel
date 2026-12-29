<?php

declare(strict_types=1);

namespace App\Services\Enums;

/** Niveau de difficulté d'une publication et points gagnés par jour (SFD §6.1). */
enum Level: string
{
    case Easy = 'easy';
    case Medium = 'medium';
    case Hard = 'hard';

    public function pointsPerDay(): int
    {
        return match ($this) {
            self::Easy => 10,
            self::Medium => 20,
            self::Hard => 30,
        };
    }

    /** Une valeur inconnue ne rapporte aucun point (comportement historique, écart E-13). */
    public static function pointsPerDayOf(?string $level): int
    {
        return self::tryFrom((string) $level)?->pointsPerDay() ?? 0;
    }
}
