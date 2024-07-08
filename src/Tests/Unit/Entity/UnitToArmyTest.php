<?php

declare(strict_types=1);

namespace App\Tests\Unit\Entity;

use App\Entity\Army;
use App\Entity\Unit;
use PHPUnit\Framework\TestCase;

class UnitToArmyTest extends TestCase
{
    public function testUnitToArmy(): void
    {
        $newArmy = new Army();
        $armyName = 'US Armed Forces';
        $newArmy->setName($armyName);
        $newUnit = new Unit();
        $unitName = 'Rifleman squad';
        $newUnit->setName($unitName);
        $newUnit->setPointsCost(220);
        $newUnit->setModelCount(12);
        $newUnit->setArmy($newArmy);
        self::assertSame($unitName, $newUnit->getName());
        self::assertSame(220, $newUnit->getPointsCost());
        self::assertSame(12, $newUnit->getModelCount());
        self::assertSame($armyName, $newUnit->getArmy()->getName());
    }
}
