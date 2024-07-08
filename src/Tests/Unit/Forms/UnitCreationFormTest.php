<?php

declare(strict_types=1);

namespace App\Tests\Unit\Forms;

use App\Entity\Unit;
use App\Form\GameCreation\UnitCreation\ApiUnitCreationFormType;
use Symfony\Component\Form\Test\TypeTestCase;

class UnitCreationFormTest extends TypeTestCase
{
    public function testValidUnitFormTest(): void
    {
        $unitData = [
            'gameId' => 1,
            'armyId' => 1,
            'isHq' => false,
            'modelCount' => 12,
            'name' => 'Volksgrenadier',
            'pointsCost' => 320,
            'weapons' => [
                [
                    'weaponId' => 1,
                    'quantity' => 3,
                ],
                [
                    'weaponId' => 2,
                    'quantity' => 2,
                ],
            ],
            'specialRules' => [
                12,
                14,
            ],
        ];
        $newUnit = new Unit();
        $form = $this->factory->create(ApiUnitCreationFormType::class, $newUnit);
        $form->submit($unitData);
        self::assertTrue($form->isValid());
    }
}
