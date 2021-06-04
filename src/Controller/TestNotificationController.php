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

        echo '<h2>Entered time:</h2>';
        foreach ($entries as $entry){
            echo '<p>'.$entry->format('Y-m-d').'</p>';
        }

        echo '<h2>Absent time:</h2>';
        foreach ($absence as $entry){
            echo '<p>'.$entry->format('Y-m-d').'</p>';
        }

        echo '<h2>Non business days:</h2>';
        foreach ($nonbusiness as $entry){
            echo '<p>'.$entry->format('Y-m-d').'</p>';
        }

        echo '<h2>Missing time:</h2>';
        $missing = $forgottenService->getMissingTimes();        

        foreach ($missing as $entry){  
            echo '<p>'.$entry->format('Y-m-d').'</p>'; 
        }
        return new Response();
    }
}
