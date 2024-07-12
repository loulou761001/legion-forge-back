<?php

declare(strict_types=1);

namespace App\Controller\Create\List;

use App\Controller\AppController;
use App\Entity\User;
use App\Repository\ArmyListRepository;
use App\Repository\ArmyRepository;
use Doctrine\ORM\EntityManagerInterface;
use Error;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Serializer\SerializerInterface;

class ApiCreateListController extends AppController
{
    private ArmyRepository $armyRepository;
    private ArmyListRepository $armyListRepository;

    public function __construct(
        SerializerInterface $serializer,
        EntityManagerInterface $manager,
        ArmyRepository $armyRepository,
        ArmyListRepository $armyListRepository,
    ) {
        parent::__construct($serializer, $manager);
        $this->armyRepository = $armyRepository;
        $this->armyListRepository = $armyListRepository;
    }

    #[Route('/api/lists/create', name: 'app_api_list_creation_create', options: [
        'security' => 'private',
        'data' => [
            'name' => 'string',
            'description' => '?string',
            'pointsCost' => 'int',
            'units' => [['unitIs' => 'int'], ['quantity' => 'int']],
        ],
    ], methods: ['POST'])]
    public function createList(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        /** @var User $user */
        $user = $this->checkIfUserIsActive();
        $armyId = $data['armyId'] ?? null;
        if ($armyId === null) {
            return $this->JsonBadRequest('Missing army id');
        }
        if (! isset($data['units']) || count($data['units']) === 0) {
            return $this->JsonBadRequest('Missing units');
        }
        $armyFound = $this->armyRepository->find($armyId);
        if ($armyFound === null) {
            return $this->JsonNotFound('No army with this id');
        }

        try {
            $data['army'] = $armyFound;
            $newList = $this->armyListRepository->createList($data, $user);
            return $this->jsonSuccess($this->serializer->serialize($newList, 'json'), 'List created', Response::HTTP_CREATED);
        } catch (Error $e) {
            return $this->jsonBadRequest(['trace' => $e->getTrace(), 'message' => $e->getMessage()]);
        }
    }
}
