<?php

declare(strict_types=1);

namespace App\Controller\Profile\Lists;

use App\Controller\AppController;
use App\Entity\User;
use App\Repository\ArmyListRepository;
use App\Repository\ArmyRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Serializer\SerializerInterface;

class ApiUserListsController extends AppController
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

    #[Route('/api/profile/lists', name: 'app_api_get_user_lists', options: ['security' => 'private'], methods: ['GET'])
    ]
    public function getUserLists(): JsonResponse
    {
        /** @var User $user * */
        $user = $this->checkIfUserIsActive();
        $lists = $this->armyListRepository->findBy(['createdBy' => $user], ['id' => 'desc']);
        $listsToReturn = [];
        foreach ($lists as $list) {
            $serializedList = $this->serializer->serialize($list, 'json', ['groups' => ['list_base_info']]);
            $listsToReturn[] = json_decode($serializedList);
        }
        return $this->jsonSuccess(['collection' => $listsToReturn]);
    }
}
