<?php

declare(strict_types=1);

namespace App\DataFixtures;

use App\Entity\Tag;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class TagFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $tags = [
            ['name' => 'Balanced', 'type' => 'army'],
            ['name' => 'Official', 'type' => 'army'],
            ['name' => 'Range-focused', 'type' => 'army'],
            ['name' => 'Melee-focused', 'type' => 'army'],
            ['name' => 'Infantry', 'type' => 'army'],
            ['name' => 'Armor', 'type' => 'army'],
            ['name' => 'Aircraft', 'type' => 'army'],
            ['name' => 'Artillery', 'type' => 'army'],
            ['name' => 'Magic', 'type' => 'army'],
            ['name' => 'Parody', 'type' => 'army'],

            ['name' => 'Easy', 'type' => 'game'],
            ['name' => 'Intermediate', 'type' => 'game'],
            ['name' => 'Hard', 'type' => 'game'],
            ['name' => 'Short', 'type' => 'game'],
            ['name' => 'Long', 'type' => 'game'],
            ['name' => 'Skirmish', 'type' => 'game'],
            ['name' => 'Small-scale', 'type' => 'game'],
            ['name' => 'Large-scale', 'type' => 'game'],
            ['name' => 'Historical', 'type' => 'game'],
            ['name' => 'Fantasy', 'type' => 'game'],
            ['name' => 'Sci-fi', 'type' => 'game'],
            ['name' => 'Beta/WIP', 'type' => 'game'],
            ['name' => 'Parody', 'type' => 'game'],
        ];
        foreach ($tags as $tag) {
            $newTag = new Tag();
            $newTag->setName($tag['name']);
            $newTag->setType($tag['type']);
            $manager->persist($newTag);
        }

        $manager->flush();
    }
}
