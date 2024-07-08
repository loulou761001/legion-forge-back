<?php

declare(strict_types=1);

namespace App\Tests\Unit\Entity;

use App\Entity\Army;
use App\Entity\GameSystem;
use App\Entity\User;
use PHPUnit\Framework\TestCase;
use Symfony\Component\String\Slugger\AsciiSlugger;

class SlugsTest extends TestCase
{
    public function testDifferentSlugArmy(): void
    {
        $usArmy = new Army();
        $armyName = 'US Armed Forces';
        $usArmy->setName($armyName);
        $slugger = new AsciiSlugger();
        $slug = $slugger->slug($armyName)->toString();
        // should be "US-Armed-Forces"

        self::assertSame($slug, $usArmy->getSlug());
        self::assertNotSame($usArmy->getName(), $usArmy->getSlug());
    }

    public function testSameSlugArmy(): void
    {
        $usArmy = new Army();
        $armyName = 'Wehrmacht';
        $usArmy->setName($armyName);
        $slugger = new AsciiSlugger();
        $slug = $slugger->slug($armyName)->toString();
        // should be "Wehrmacht*_"

        self::assertSame($slug, $usArmy->getSlug());
        self::assertSame($usArmy->getName(), $usArmy->getSlug());
    }

    public function testSameSlugGame(): void
    {
        $warhammer = new GameSystem();
        $gameName = 'Warhammer';
        $warhammer->setName($gameName);
        $slugger = new AsciiSlugger();
        $slug = $slugger->slug($gameName)->toString();
        self::assertSame($slug, $warhammer->getSlug());
        self::assertSame($warhammer->getName(), $warhammer->getSlug());
    }

    public function testDifferentSlugGame(): void
    {
        $ww2Game = new GameSystem();
        $gameName = 'Axis & Allies';
        $ww2Game->setName($gameName);
        $slugger = new AsciiSlugger();
        $slug = $slugger->slug($gameName)->toString();
        self::assertSame($slug, $ww2Game->getSlug());
        self::assertNotSame($ww2Game->getName(), $ww2Game->getSlug());
        self::assertStringContainsString('-', $ww2Game->getSlug());
    }

    public function testDifferentSlugUser(): void
    {
        $newUser = new User();
        $username = 'Louis Cherik';
        $newUser->setUsername($username);
        $slugger = new AsciiSlugger();
        $slug = $slugger->slug($username)->toString();
        self::assertSame($slug, $newUser->getSlug());
        self::assertNotSame($newUser->getUsername(), $newUser->getSlug());
        self::assertStringContainsString('-', $newUser->getSlug());
    }

    public function testSameSlugUser(): void
    {
        $newUser = new User();
        $username = 'Loulou76100';
        $newUser->setUsername($username);
        $slugger = new AsciiSlugger();
        $slug = $slugger->slug($username)->toString();
        self::assertSame($slug, $newUser->getSlug());
        self::assertSame($newUser->getUsername(), $newUser->getSlug());
        self::assertStringNotContainsString('-', $newUser->getSlug());
    }
}
