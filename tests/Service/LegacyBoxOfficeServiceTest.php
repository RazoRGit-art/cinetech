<?php

declare(strict_types=1);

namespace App\Tests\Service;

use App\Service\LegacyBoxOfficeService;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Tests de non-régression du module Legacy (cahier des charges de Claire Moreau).
 */
final class LegacyBoxOfficeServiceTest extends TestCase
{
    private LegacyBoxOfficeService $service;

    protected function setUp(): void
    {
        $this->service = new LegacyBoxOfficeService();
    }

    public function testBadgeUsesTagInUppercase(): void
    {
        self::assertSame('[IMAX] Inception', $this->service->formatBadge(['title' => 'Inception', 'tag' => 'imax']));
    }

    public function testBadgeWithoutTagFallsBackToStandard(): void
    {
        self::assertSame('[STANDARD] Anatomie', $this->service->formatBadge(['title' => 'Anatomie', 'tag' => null]));
        self::assertSame('[STANDARD] Anatomie', $this->service->formatBadge(['title' => 'Anatomie', 'tag' => '']));
        self::assertSame('[STANDARD] Anatomie', $this->service->formatBadge(['title' => 'Anatomie']));
    }

    /**
     * @param array<int, int|float|null> $ratings
     */
    #[DataProvider('averages')]
    public function testAverageIgnoresMissingRatings(array $ratings, float $expected): void
    {
        self::assertSame($expected, $this->service->calculateAverageRating($ratings));
    }

    public static function averages(): iterable
    {
        yield 'deux notes (ticket #03)' => [[5, 2], 3.5];
        yield 'note manquante ignorée' => [[5, null, 4], 4.5];
        yield 'aucune note' => [[], 0.0];
        yield 'uniquement des null' => [[null, null], 0.0];
        yield 'arrondi au dixième' => [[5, 4, 5], 4.7];
    }

    #[DataProvider('prices')]
    public function testTicketPrice(int $age, bool $isMember, float $expected): void
    {
        self::assertSame($expected, $this->service->calculateTicketPrice(12.0, $age, $isMember));
    }

    public static function prices(): iterable
    {
        yield 'adulte plein tarif' => [30, false, 12.0];
        yield 'adulte abonné : -20 %' => [30, true, 9.6];
        yield 'moins de 18 ans : -25 %' => [17, false, 9.0];
        yield '18 ans pile : plein tarif' => [18, false, 12.0];
        yield '64 ans : plein tarif' => [64, false, 12.0];
        yield '65 ans pile : -25 %' => [65, false, 9.0];
        yield 'jeune abonné : cumul -25 % puis -20 %' => [16, true, 7.2];
        yield 'senior abonné : cumul' => [70, true, 7.2];
    }
}
