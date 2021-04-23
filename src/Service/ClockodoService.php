<?php

namespace App\Service;

use Symfony\Contracts\HttpClient\HttpClientInterface;

class  ClockodoService
{

    private HttpClientInterface $client;

    private string $host = "https://my.clockodo.com/api/";

    private string $user_id;
    private string $user_email;
    private string $user_token;
    
    function __construct(HttpClientInterface $client, string $user_id, string $user_email, string $user_token){
        $this->client = $client;
        $this->user_id = $user_id;
        $this->user_email = $user_email;
        $this->user_token = $user_token;
    }

    private ?array $entry_days_cache = null;
    private ?array $absences_cache = null;

    function getEntries(){
        if ($this->entry_days_cache !== null){
            return $this->entry_days_cache;
        }
        $today = new \DateTimeImmutable("now");
        $lastWeek = $today->modify('-7 day');
        $yesterday = $today->modify('-1 day');

        $response = $this->client->request(
            'GET',
            'https://my.clockodo.com/api/entries?time_since='.$lastWeek->format('Y-m-d').'%2000:00:00&time_until='.$yesterday->format('Y-m-d').'%2023:59:59&users_id=119226',
            [
                'headers' => [
                    'X-ClockodoApiUser' => $this->user_email,
                    'X-ClockodoApiKey' => $this->user_token
                ],
            ]
        );

        $entry_days = [];

        foreach ($response->toArray()['entries'] as $entry){
            $date_from = new \DateTimeImmutable($entry['time_since']);
            $date_from = new \DateTimeImmutable($date_from->format('Y-m-d'));
            if (!in_array($date_from, $entry_days) && $date_from->format('w') !== "0" && $date_from->format('w') !== "6"){
                $entry_days[] = $date_from;
            }
        }
        $this->entry_days_cache = $entry_days;

        return $entry_days;

    }

    function getAbsences() : array{
        if ($this->absences_cache !== null){
            return $this->absences_cache;
        }
        $today = new \DateTimeImmutable("now");

        $response = $this->client->request(
            'GET',
            'https://my.clockodo.com/api/absences?year='.$today->format('Y').'&users_id='.$this->user_id,
            [
                'headers' => [
                    'X-ClockodoApiUser' => $this->user_email,
                    'X-ClockodoApiKey' => $this->user_token
                ],
            ]
        );

        $absence_days = [];

        foreach ($response->toArray()['absences'] as $absence){
            if ($absence['status'] < 2){
                $date_from = new \DateTimeImmutable($absence['date_since']);
                $date_until = new \DateTimeImmutable($absence['date_until']);

                for($i = \DateTime::createFromImmutable($date_from); $i <= $date_until; $i->modify('+1 day')){
                    $absence_days[] = \DateTimeImmutable::createFromMutable($i);
                }
            }
        }
        $this->absences_cache = $absence_days;

        return $absence_days;
    }

}
