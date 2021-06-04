<?php

namespace App\Controller;

use App\Service\ClockodoService;
use App\Service\ForgottenEntryService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Notifier\Notification\Notification;
use Symfony\Component\Notifier\NotifierInterface;
use Symfony\Component\Notifier\Recipient\Recipient;

class TestNotificationController extends AbstractController
{

    private NotifierInterface $notifier;

    function __construct(NotifierInterface $notifier){
        $this->notifier = $notifier;
    }


    /**
     * @Route("/test/notification", name="test_notification")
     */
    public function index(ClockodoService $clockodo, ForgottenEntryService $forgottenService): Response
    {

        $entries = $clockodo->getEntries();

        $absence = $clockodo->getAbsences();

        $nonbusiness = $clockodo->getNonBusinessDays();

        $missing = $forgottenService->getMissingTimes();

        return $this->render('test/overview.html.twig', [
            'missings' => $missing,
            'nonbusiness' => $nonbusiness,
            'absences' => $absence,
            'entries' => $entries
        ]);
    }
}
