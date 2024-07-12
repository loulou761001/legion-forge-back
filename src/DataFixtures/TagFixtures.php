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
            ['name' => 'Stealth', 'type' => 'army'],
            ['name' => 'Guerrilla', 'type' => 'army'],
            ['name' => 'High-tech', 'type' => 'army'],
            ['name' => 'Low-tech', 'type' => 'army'],
            ['name' => 'Elite', 'type' => 'army'],
            ['name' => 'Horde', 'type' => 'army'],
            ['name' => 'Siege', 'type' => 'army'],
            ['name' => 'Fast-moving', 'type' => 'army'],
            ['name' => 'Slow-moving', 'type' => 'army'],
            ['name' => 'Undead', 'type' => 'army'],
            ['name' => 'Mechanical', 'type' => 'army'],
            ['name' => 'Cybernetic', 'type' => 'army'],
            ['name' => 'Aquatic', 'type' => 'army'],
            ['name' => 'Amphibious', 'type' => 'army'],
            ['name' => 'Nomadic', 'type' => 'army'],
            ['name' => 'Religious', 'type' => 'army'],
            ['name' => 'Mercenary', 'type' => 'army'],
            ['name' => 'Mystical', 'type' => 'army'],
            ['name' => 'Robotic', 'type' => 'army'],
            ['name' => 'Alien', 'type' => 'army'],
            ['name' => 'Mechanized', 'type' => 'army'],
            ['name' => 'Fanatical', 'type' => 'army'],
            ['name' => 'Pirate', 'type' => 'army'],
            ['name' => 'Experimental', 'type' => 'army'],
            ['name' => 'Urban', 'type' => 'army'],
            ['name' => 'Rural', 'type' => 'army'],
            ['name' => 'Subterranean', 'type' => 'army'],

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
            ['name' => 'Cooperative', 'type' => 'game'],
            ['name' => 'Competitive', 'type' => 'game'],
            ['name' => 'Solo', 'type' => 'game'],
            ['name' => 'Team-based', 'type' => 'game'],
            ['name' => 'Abstract', 'type' => 'game'],
            ['name' => 'Campaign', 'type' => 'game'],
            ['name' => 'Expansion', 'type' => 'game'],
            ['name' => 'Deck-building', 'type' => 'game'],
            ['name' => 'Drafting', 'type' => 'game'],
            ['name' => 'Tile-placement', 'type' => 'game'],
            ['name' => 'Resource-management', 'type' => 'game'],
            ['name' => 'Area-control', 'type' => 'game'],
            ['name' => 'Worker-placement', 'type' => 'game'],
            ['name' => 'Dice-driven', 'type' => 'game'],
            ['name' => 'Puzzle', 'type' => 'game'],
            ['name' => 'Exploration', 'type' => 'game'],
            ['name' => 'Political', 'type' => 'game'],
            ['name' => 'Diplomatic', 'type' => 'game'],
            ['name' => 'Intrigue', 'type' => 'game'],
            ['name' => 'Economic', 'type' => 'game'],
            ['name' => 'Social deduction', 'type' => 'game'],
            ['name' => 'Bluffing', 'type' => 'game'],
            ['name' => 'Simulation', 'type' => 'game'],
            ['name' => 'Adventure', 'type' => 'game'],
        ];
        foreach ($tags as $tag) {
            $newTag = new Tag();
            $newTag->setName($tag['name']);
            $newTag->setType($tag['type']);
            $manager->persist($newTag);
            $this->addReference(strtolower(str_replace([' ', '.', '-'], '', $newTag->getName())), $newTag);
        }

        $manager->flush();
    }
}
