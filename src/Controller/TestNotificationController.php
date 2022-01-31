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
use Symfony\Component\Notifier\ChatterInterface;
use Symfony\Component\Notifier\Message\ChatMessage;

class TestNotificationController extends AbstractController
{

    private ChatterInterface $notifier;

    function __construct(ChatterInterface $notifier){
        $this->notifier = $notifier;
    }


    public function teams() : Response{
        $notification = (new ChatMessage('Vorsicht: Am wurde keine Zeit erfasst.'));

        $this->notifier->send($notification); 
        return new Response();
    }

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
