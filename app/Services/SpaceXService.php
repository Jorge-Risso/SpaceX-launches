<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class SpaceXService
{
    protected $baseUrl = 'https://api.spacexdata.com/v4';

    public function getAllLaunchesWithCrew($limit = 10)
        {
           $response = Http::post("{$this->baseUrl}/launches/query", [
            'query' => [
                'crew' => ['$ne' => []]
            ],
            'options' => [
                'limit' => $limit,
                'sort' => ['date_utc' => 'desc']
            ]
        ]);

        if ($response->successful()) {
            return $response->json()['docs'] ?? [];
        }

        return [];
    }


    public function getLaunchWithCrew($launchId)
    {
        // Pega os dados do lançamento
        $launchResponse = Http::get("{$this->baseUrl}/launches/{$launchId}");
        if(!$launchResponse->ok()){
            return ['launch' => null, 'crew' =>[]];
        }

        $launch = $launchResponse->json();

        if (!$launch) {
            return ['launch' => null, 'crew' => []];
        }
        $crewData = [];

        if (!empty($launch['crew'])) {
            foreach ($launch['crew'] as $crewId) {
                $crewResponse = Http::get("{$this->baseUrl}/crew/{$crewId}");
                if ($crewResponse->ok()) {
                    $crewData[] = $crewResponse->json();
                }
            }
        }

        // Retorna os dados organizados
        return [
            'launch' => $launch,
            'crew' => $crewData
        ];
    }

}



