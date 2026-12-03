<?php

namespace App\Service;

use App\Entity\WatchlistItem;
use App\Enum\WatchStatus;

/**
 * Logique métier de la watchlist : taux de complétion et temps restant à regarder.
 */
final class WatchlistStats
{
    /**
     * @param WatchlistItem[] $items
     *
     * @return array{total: int, watched: int, completion: int, remainingMinutes: int}
     */
    public function compute(array $items): array
    {
        $total = \count($items);
        $watched = 0;
        $remainingMinutes = 0;

        foreach ($items as $item) {
            if (WatchStatus::Watched === $item->getStatus()) {
                ++$watched;
            } else {
                $remainingMinutes += $item->getMovie()->getDuration() ?? 0;
            }
        }

        return [
            'total' => $total,
            'watched' => $watched,
            'completion' => 0 === $total ? 0 : (int) round($watched * 100 / $total),
            'remainingMinutes' => $remainingMinutes,
        ];
    }
}
