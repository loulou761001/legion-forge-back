<?php

namespace App\Controller\Create\Game;

use App\Controller\AppController;
use App\Entity\GameSystem;
use App\Entity\SpecialRule;
use App\Entity\Stat;
use App\Form\GameCreation\ApiGameCreationFormType;
use App\Repository\ArmyRepository;
use App\Repository\GameSystemRepository;
use App\Repository\MediaObjectsRepository;
use App\Repository\SpecialRuleRepository;
use App\Repository\StatRepository;
use App\Repository\TagRepository;
use App\Repository\UnitRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Serializer\SerializerInterface;


class ApiCreateGameController extends AppController
{
  private $armyRepository;
  private $unitRepository;
  private $gameSystemRepository;
  private $tagRepository;
  private $specialRuleRepository;
  private $statRepository;
  private $mediaObjectsRepository;

  public function __construct(
    SerializerInterface    $serializer,
    EntityManagerInterface $manager,
    ArmyRepository         $armyRepository,
    UnitRepository         $unitRepository,
    GameSystemRepository   $gameSystemRepository,
    TagRepository          $tagRepository,
    SpecialRuleRepository  $specialRuleRepository,
    StatRepository         $statRepository,
    MediaObjectsRepository $mediaObjectsRepository
  )
  {
    parent::__construct($serializer, $manager);
    $this->armyRepository = $armyRepository;
    $this->unitRepository = $unitRepository;
    $this->gameSystemRepository = $gameSystemRepository;
    $this->tagRepository = $tagRepository;
    $this->specialRuleRepository = $specialRuleRepository;
    $this->statRepository = $statRepository;
    $this->mediaObjectsRepository = $mediaObjectsRepository;
  }


  #[Route('/api/game_creation/create', name: 'app_api_game_creation_create', options: [
    'security' => 'private',
    'data' => [
      "name" => "string",
      "description" => "string",
      "shortDescription" => "?string",
      "tags" => "int[]",
    ]
  ], methods: ['POST'])]
  public function exploreArmies(Request $request): JsonResponse
  {
    $user = $this->checkIfUserIsGameCreator();
    $data = json_decode($request->request->get('data'), true);
    $form = $this->createForm(ApiGameCreationFormType::class, new GameSystem());
    $form->submit($data);

    if ($form->isSubmitted() && $form->isValid()) {
      $newGame = new GameSystem();
      $newGame->setName($data["name"]);
      $newGame->setDescription($data["description"]);
      $newGame->setCreatedBy($this->getUser());
      $rulesFile = $request->files->get('file');
      if ($rulesFile !== null) {
        $newFile = $this->mediaObjectsRepository->uploadFile($rulesFile, "rules", $newGame->getName());
        $newGame->setRulesPdf($newFile);
      }
      foreach ($data["tags"] as $tagId) {
        $tag = $this->tagRepository->find($tagId);
        $newGame->addTag($tag);
      }
      foreach ($data["specialRules"] as $specialRule) {
        $newRule = new SpecialRule();
        $newRule->setCreatedBy($this->getUser());
        $newRule->setName($specialRule["name"]);
        $newRule->setDescription($specialRule["description"]);
        $newRule->setType($specialRule["type"]);
        $newRule->setGame($newGame);
        $this->specialRuleRepository->save($newRule, true);
        $newGame->addSpecialRule($newRule);
      }
      foreach ($data["stats"] as $stat) {
        $newStat = new Stat();
        $newStat->setCreatedBy($this->getUser());
        $newStat->setName($stat["name"]);
        $newStat->setShortName($stat["shortName"]);
        $newStat->setType($stat["type"]);
        $newStat->setGame($newGame);
        $this->statRepository->save($newStat, true);
        $newGame->addStat($newStat);
      }
      $this->gameSystemRepository->save($newGame, true);
      return $this->jsonSuccess($this->serializer->serialize($newGame, 'json'), "Game created", Response::HTTP_CREATED);
    } else {
      $errors = $this->getFormErrorsFormType($form);
      return $this->jsonBadRequest($errors);
    }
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
      $unitObj = $this->unitRepository->getUnitDetails($this->getIdNumberFromString($unit));
      $armyHydrated->units[$index] = $unitObj;
    }

    $gameObj = $this->gameSystemRepository->find($this->getIdNumberFromString($armyHydrated->gameSystem));
    $armyHydrated->gameSystem = json_decode($this->serializer->serialize($gameObj, "json", ['groups' => 'base_info']));

    return $this->jsonSuccess(json_encode($armyHydrated));
  }
}