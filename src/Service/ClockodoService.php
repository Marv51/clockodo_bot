<?php

namespace App\Service;

use Symfony\Contracts\HttpClient\HttpClientInterface;
use Symfony\Contracts\Cache\ItemInterface;
use Symfony\Contracts\Cache\CacheInterface;

class  ClockodoService
{

    private HttpClientInterface $client;

    private string $host = "https://my.clockodo.com/api/";

    private string $user_id;
    private string $user_email;
    private string $user_token;

    private CacheInterface $cache;
    
    function __construct(HttpClientInterface $client, string $user_id, string $user_email, string $user_token, CacheInterface $cache){
        $this->client = $client;
        $this->user_id = $user_id;
        $this->user_email = $user_email;
        $this->user_token = $user_token;
        $this->cache = $cache;
    }

    private ?array $entry_days_cache = null;
    private ?array $absences_cache = null;
    private ?array $nonBusiness_cache = null;

    function getEntries(){
        if ($this->entry_days_cache !== null){
            return $this->entry_days_cache;
        }
        $today = new \DateTimeImmutable("now");
        $lastWeek = $today->modify('-7 day');
        $yesterday = $today->modify('-1 day');

        $response = $this->client->request(
            'GET',
            'https://my.clockodo.com/api/v2/entries?time_since='.$lastWeek->format('Y-m-d').'T00:00:00Z&time_until='.$yesterday->format('Y-m-d').'T23:59:59Z&filter[users_id]=119226',
            [
                'headers' => [
                    'X-ClockodoApiUser' => $this->user_email,
                    'X-ClockodoApiKey' => $this->user_token,
                    'X-Clockodo-External-Application' => 'Clockodo-Bot;marvin.ruehe@gb-t.de'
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

    private function getNonBusinessDaysForYear(int $year) :  array{
        $response = $this->client->request(
            'GET',
            'https://my.clockodo.com/api/nonbusinessdays?year='.$year.'&nonbusinessgroups_id=5627',
            [
                'headers' => [
                    'X-ClockodoApiUser' => $this->user_email,
                    'X-ClockodoApiKey' => $this->user_token,
                    'X-Clockodo-External-Application' => 'Clockodo-Bot;marvin.ruehe@gb-t.de'
                ],
            ]
        );

        $nonbusiness = [];

        foreach ($response->toArray()['nonbusinessdays'] as $day){
            $date = new \DateTimeImmutable($day['date']);
            $nonbusiness[] = $date;
        }
        return $nonbusiness;
    }


    public function getNonBusinessDays() : array {
        $value = $this->cache->get('nonbusinessdays', function (ItemInterface $item) {
            $item->expiresAfter(60*60*24);

            $today = new \DateTimeImmutable("now");
            $nonbusiness = $this->getNonBusinessDaysForYear($today->format('Y'));

            $lastWeek = $today->modify('-7 day');
            if ($lastWeek->format('Y') != $today->format('Y')) {
                $nonbusiness_last = $this->getNonBusinessDaysForYear($lastWeek->format('Y'));
                foreach ($nonbusiness_last as $b) {
                    $nonbusiness[] = $b;
                }
            }

            return $nonbusiness;
        });
        return $value;
    }

    private function getAbsencesForYear(int $year) : array {
        $response = $this->client->request(
            'GET',
            'https://my.clockodo.com/api/absences?year='.$year.'&users_id='.$this->user_id,
            [
                'headers' => [
                    'X-ClockodoApiUser' => $this->user_email,
                    'X-ClockodoApiKey' => $this->user_token,
                    'X-Clockodo-External-Application' => 'Clockodo-Bot;marvin.ruehe@gb-t.de'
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
        return $absence_days;
    }

    public function getAbsences() : array{
        if ($this->absences_cache !== null){
            return $this->absences_cache;
        }
        $today = new \DateTimeImmutable("now");

        $absence_days = $this->getAbsencesForYear($today->format('Y'));
        
        $lastWeek = $today->modify('-7 day');
        if ($lastWeek->format('Y') != $today->format('Y')) {
            $absence_last = $this->getAbsencesForYear($lastWeek->format('Y'));
            foreach ($absence_last as $b) {
                $absence_days[] = $b;
            }
        }

        $this->absences_cache = $absence_days;

        return $absence_days;
    }

}
