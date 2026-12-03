<?php

declare(strict_types=1);

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class LegacyReportControllerTest extends WebTestCase
{
    public function testReportRendersWithCorrectFigures(): void
    {
        $client = static::createClient();
        $client->request('GET', '/legacy/rapport');

        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('h1', 'Rapport Legacy');
        self::assertAnySelectorTextContains('li', '[IMAX] Inception — Moyenne : 4.7/5');
        self::assertAnySelectorTextContains('li', '[VO] Parasite — Moyenne : 4.5/5');
        self::assertAnySelectorTextContains('li', "[STANDARD] Anatomie d'une chute — Moyenne : 0/5");
        self::assertAnySelectorTextContains('li', 'Senior (65 ans, non membre) : 9 €');
        self::assertAnySelectorTextContains('li', 'Étudiant membre (16 ans, abonné) : 7.2 €');
    }
}
