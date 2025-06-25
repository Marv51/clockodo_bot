<?php

namespace App\Controller;

use App\Service\ClockodoService;
use App\Service\ForgottenEntryService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class TestNotificationController extends AbstractController
{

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
