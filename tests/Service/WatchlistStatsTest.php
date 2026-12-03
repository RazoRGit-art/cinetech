<?php

namespace App\Tests\Service;

use App\Entity\Movie;
use App\Entity\User;
use App\Entity\WatchlistItem;
use App\Enum\WatchStatus;
use App\Service\WatchlistStats;
use PHPUnit\Framework\TestCase;

final class WatchlistStatsTest extends TestCase
{
    public function testCompletionAndRemainingTimeIgnoreWatchedMovies(): void
    {
        $user = new User();
        $item = fn (int $duration, WatchStatus $status) => (new WatchlistItem($user, (new Movie())->setDuration($duration)))->setStatus($status);

        $stats = (new WatchlistStats())->compute([
            $item(120, WatchStatus::Watched),
            $item(90, WatchStatus::Watching),
            $item(100, WatchStatus::ToWatch),
        ]);

        self::assertSame(['total' => 3, 'watched' => 1, 'completion' => 33, 'remainingMinutes' => 190], $stats);
    }

    public function testEmptyListIsZeroNotDivisionByZero(): void
    {
        self::assertSame(['total' => 0, 'watched' => 0, 'completion' => 0, 'remainingMinutes' => 0], (new WatchlistStats())->compute([]));
    }
}
