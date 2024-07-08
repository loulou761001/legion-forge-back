<?php

declare(strict_types=1);

namespace App\Controller\Create\Game;

use App\Controller\AppController;
use App\Entity\GameSystem;
use App\Form\GameCreation\ApiGameCreationFormType;
use App\Repository\GameSystemRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Serializer\SerializerInterface;

class ApiCreateGameController extends AppController
{
    private GameSystemRepository $gameSystemRepository;
    public function __construct(
        SerializerInterface $serializer,
        EntityManagerInterface $manager,
        GameSystemRepository $gameSystemRepository,
    ) {
        parent::__construct($serializer, $manager);
        $this->gameSystemRepository = $gameSystemRepository;
    }

    #[Route('/api/game_creation/create', name: 'app_api_game_creation_create', options: [
        'security' => 'private',
        'data' => [
            'data' => ['name' => 'string',
                'description' => 'string',
                'shortDescription' => '?string',
                'tags' => 'int[]',
                'stats' => [[
                    'name' => 'string',
                    'shortName' => 'string',
                    'type' => "'unit' | 'weapon'",
                ],
                ],
                'rules' => [[
                    'name' => 'string',
                    'description' => 'string',
                    'type' => "'unit' | 'weapon'",
                ],
                ],

            ],
            'file' => 'File',

        ],

    ], methods: ['POST'])]
    public function createGame(Request $request): JsonResponse
    {
        $this->checkIfUserIsGameCreator();
        $data = json_decode($request->request->get('data'), true);
        $form = $this->createForm(ApiGameCreationFormType::class, new GameSystem());
        $form->submit($data);
        if ($form->isSubmitted() && $form->isValid()) {
            $newGame = $this->gameSystemRepository->createGame($data, $this->getUser(), $request->files->get('file'));
            return $this->jsonSuccess($this->serializer->serialize($newGame, 'json'), 'Game created', Response::HTTP_CREATED);
        }
        $errors = $this->getFormErrorsFormType($form);
        return $this->jsonBadRequest($errors);
    }
}
