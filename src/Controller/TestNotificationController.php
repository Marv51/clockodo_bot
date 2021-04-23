<?php

namespace App\Controller;

use App\Service\ClockodoService;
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
    public function index(ClockodoService $clockodo): Response
    {

        $entries = $clockodo->getEntries();

        $absence = $clockodo->getAbsences();

        echo '<h2>Entered time:</h2>';
        foreach ($entries as $entry){
            echo '<p>'.$entry->format('Y-m-d').'</p>';
        }

        echo '<h2>Absent time:</h2>';
        foreach ($absence as $entry){
            echo '<p>'.$entry->format('Y-m-d').'</p>';
        }

        echo '<h2>Missing time:</h2>';

        $today = new \DateTimeImmutable("now");
        $lastWeek = $today->modify('-7 day');
        $yesterday = $today->modify('-1 day');

        $missing = [];

        for($i = new \DateTime($lastWeek->format('Y-m-d')); $i <= $yesterday; $i->modify('+1 day')){
            if ($i->format('w') !== '0' && $i->format('w') !== '6'){

                if (!in_array($i, $entries) && !in_array($i, $absence)){
                    $missing[] = \DateTimeImmutable::createFromMutable($i);
                }                
            }
        }

        foreach ($missing as $entry){
            $notification = (new Notification('Clockodo Zeiterfassung'))
            ->content('Vorsicht: Am '.$entry->format('l, d.m.Y'). ' wurde keine Zeit erfasst.')
            ->importance(Notification::IMPORTANCE_HIGH);
    
            $this->notifier->send($notification);   
            echo '<p>'.$entry->format('Y-m-d').'</p>'; 
        }
        return new Response();
    }
}
