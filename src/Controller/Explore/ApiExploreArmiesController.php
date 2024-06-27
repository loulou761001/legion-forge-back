<?php

namespace App\Controller\Explore;

use App\Controller\AppController;
use App\Repository\ArmyRepository;
use App\Repository\GameSystemRepository;
use App\Repository\TagRepository;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Serializer\SerializerInterface;


class ApiExploreArmiesController extends AppController
{
  private $tagRepository;
  private $armyRepository;
  private $userRepository;
  private $gameSystemRepository;

  public function __construct(
    SerializerInterface    $serializer,
    EntityManagerInterface $manager,
    ArmyRepository         $armyRepository,
    TagRepository          $tagRepository,
    UserRepository         $userRepository,
    GameSystemRepository   $gameSystemRepository
  )
  {
    parent::__construct($serializer, $manager);
    $this->armyRepository = $armyRepository;
    $this->tagRepository = $tagRepository;
    $this->userRepository = $userRepository;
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
      $armyHydrated = json_decode($this->serializer->serialize($army, "json"));
      $createdByHydrated = $this->userRepository->find($this->getIdNumberFromString($armyHydrated->createdBy));

      $armyHydrated->createdBy = json_decode($this->serializer->serialize($createdByHydrated, "json", ['groups' => 'user_public']));
      foreach ($armyHydrated->tags as $index => $tag) {
        $tagObj = $this->tagRepository->find($this->getIdNumberFromString($tag));
        $armyHydrated->tags[$index] = json_decode($this->serializer->serialize($tagObj, "json", ['groups' => 'base_info']));
      }

      $gameObj = $this->gameSystemRepository->find($this->getIdNumberFromString($armyHydrated->gameSystem));
      $armyHydrated->gameSystem = json_decode($this->serializer->serialize($gameObj, "json", ['groups' => 'base_info']));
      $result[] = $armyHydrated;
    }

    return $this->jsonSuccess($result);
  }
}