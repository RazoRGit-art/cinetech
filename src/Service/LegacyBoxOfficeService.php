<?php

declare(strict_types=1);

namespace App\Service;

final class LegacyBoxOfficeService
{
    private const SENIOR_AGE = 65;
    private const ADULT_AGE = 18;
    private const AGE_DISCOUNT = 0.75;    // -25 %
    private const MEMBER_DISCOUNT = 0.80; // -20 %

    /**
     * @param array{title: string, tag?: ?string} $entry
     */
    public function formatBadge(array $entry): string
    {
        // RCA : strtoupper(null) levait une TypeError (HTTP 500) pour un film sans tag.
        $tag = $entry['tag'] ?? '';

        return '['.('' === $tag ? 'STANDARD' : strtoupper($tag)).'] '.$entry['title'];
    }

    /**
     * @param array<int, int|float|null> $ratings
     */
    public function calculateAverageRating(array $ratings): float
    {
        // Les avis sans note ne comptent pas ; aucune note => 0 (évite la division par zéro).
        $rated = array_filter($ratings, static fn ($rating) => null !== $rating);

        if ([] === $rated) {
            return 0.0;
        }

        return round(array_sum($rated) / \count($rated), 1);
    }

    public function calculateTicketPrice(float $basePrice, int $age, bool $isMember): float
    {
        $price = $basePrice;

        // Moins de 18 ans ou dès 65 ans inclus : -25 %.
        if ($age < self::ADULT_AGE || $age >= self::SENIOR_AGE) {
            $price *= self::AGE_DISCOUNT;
        }

        // Cumulable avec la remise abonné (ce n'était pas le cas avec le elseif d'origine).
        if ($isMember) {
            $price *= self::MEMBER_DISCOUNT;
        }

        return round($price, 2);
    }
}
