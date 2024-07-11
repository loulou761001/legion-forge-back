<?php

declare(strict_types=1);

namespace App\Controller\ReportMail;

use App\Controller\AppController;
use App\Entity\User;
use App\Service\Mailer\SendReportMail\SendReportMail;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Serializer\SerializerInterface;

class ApiReportMailController extends AppController
{
    private SendReportMail $sendReportMail;

    public function __construct(
        SerializerInterface $serializer,
        EntityManagerInterface $manager,
        SendReportMail $sendReportMail,
    ) {
        parent::__construct($serializer, $manager);
        $this->sendReportMail = $sendReportMail;
    }

    #[Route('/api/report', name: 'app_api_report', options: [
        'security' => 'private',
        'data' => [
            'url' => 'string',
            'message' => 'string',
        ],
    ], methods: ['POST'])]
    public function register(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        if (! isset($data['url']) || ! isset($data['message'])) {
            return $this->jsonBadRequest('Missing URL or message');
        }
        /** @var User $user */
        $user = $this->getUser();
        $this->sendReportMail->sendEmail($data['message'], $user->getUsername(), $user->getId(), $data['url']);
        return $this->jsonSuccess(null, 'Mail sent');
    }
}
