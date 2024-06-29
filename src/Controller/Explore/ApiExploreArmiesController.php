<?php

namespace App\Controller\Explore;

use App\Controller\AppController;
use App\Repository\ArmyRepository;
use App\Repository\GameSystemRepository;
use App\Repository\UnitRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Serializer\SerializerInterface;


class ApiExploreArmiesController extends AppController
{
  private $armyRepository;
  private $unitRepository;
  private $gameSystemRepository;

  public function __construct(
    SerializerInterface    $serializer,
    EntityManagerInterface $manager,
    ArmyRepository         $armyRepository,
    UnitRepository         $unitRepository,
    GameSystemRepository   $gameSystemRepository
  )
  {
    parent::__construct($serializer, $manager);
    $this->armyRepository = $armyRepository;
    $this->unitRepository = $unitRepository;
    $this->gameSystemRepository = $gameSystemRepository;
  }


  #[Route('/api/armies/explore', name: 'app_api_armies_explore', options: [
    'security' => 'private',
    'data' => [
      'filters' => ["tags" => "Array", "game" => "int"],
      'page' => "int",
    ]
  ], methods: ['POST'])]
  public function exploreArmies(Request $request): JsonResponse
  {
    $this->checkIfUserIsActive();

    $data = json_decode($request->getContent(), true);

    $armies = $this->armyRepository->findArmiesWithTags($data["tags"], $data["gameId"] ?? null);
    $result = [];
    foreach ($armies as $army) {
      $armyHydrated = json_decode($this->serializer->serialize($army, "json", ["groups" => "explore_info"]));
      $armyHydrated = $this->armyRepository->getTagsAndAuthor($armyHydrated);

      $gameObj = $this->gameSystemRepository->find($this->getIdNumberFromString($armyHydrated->gameSystem));
      $armyHydrated->gameSystem = json_decode($this->serializer->serialize($gameObj, "json", ['groups' => 'base_info']));
      $result[] = $armyHydrated;
    }

    return $this->jsonSuccess($result);
  }

  #[Route('/api/armies/explore/details/{armySlug}', name: 'app_api_armies_explore_details', options: [
    'security' => 'private',
  ], methods: ['GET'])]
  public function exploreArmiesDetails(Request $request, string $armySlug): JsonResponse
  {
    $this->checkIfUserIsActive();

    $army = $this->armyRepository->findOneBy(["slug" => $armySlug]);

    if ($army === null) {
      return $this->jsonNotFound("Army");
    }

    $armyHydrated = json_decode($this->serializer->serialize($army, "json", ["groups" => "full_info"]));

    $armyHydrated = $this->armyRepository->getTagsAndAuthor($armyHydrated);

    foreach ($armyHydrated->units as $index => $unit) {
      $unitObj = $this->unitRepository->find($this->getIdNumberFromString($unit));
      $armyHydrated->units[$index] = json_decode($this->serializer->serialize($unitObj, "json", ['groups' => 'details_info']));
    }

    $gameObj = $this->gameSystemRepository->find($this->getIdNumberFromString($armyHydrated->gameSystem));
    $armyHydrated->gameSystem = json_decode($this->serializer->serialize($gameObj, "json", ['groups' => 'base_info']));

    return $this->jsonSuccess(json_encode($armyHydrated));
  }
}