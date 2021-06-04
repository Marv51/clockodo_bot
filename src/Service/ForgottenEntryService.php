<?php

namespace App\Service;

use App\Service\ClockodoService;

class ForgottenEntryService
{
    private ClockodoService $service;

    function __construct(ClockodoService $service){
        $this->service = $service;
    }

    function getMissingTimes() : array{
        $today = new \DateTimeImmutable("now");
        $lastWeek = $today->modify('-7 day');
        $yesterday = $today->modify('-1 day');

        $missing = [];

        for($i = new \DateTime($lastWeek->format('Y-m-d')); $i <= $yesterday; $i->modify('+1 day')){
            if ($i->format('w') !== '0' && $i->format('w') !== '6'){

                if (!in_array($i, $this->service->getEntries()) 
                    && !in_array($i, $this->service->getAbsences())
                    && !in_array($i, $this->service->getNonBusinessDays())){
                    $missing[] = \DateTimeImmutable::createFromMutable($i);
                }                
            }
        }
        return $missing;
    }
}