<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Conference;
use App\Models\User;

class ConferenceSeeder extends Seeder
{
    public function run(): void
    {
        $conferences = [
            [
                'title' => 'Programavimo pagrindai',
                'description' => 'Konferencija apie programavimą.',
                'speaker' => 'Jonas Jonaitis',
                'date' => now()->addDays(10)->format('Y-m-d'),
                'time' => '10:00',
                'location' => 'Vilnius'
            ],
            [
                'title' => 'Dirbtinis intelektas versle',
                'description' => 'Dirbtinio intelekto taikymas versle.',
                'speaker' => 'Petras Petraitis',
                'date' => now()->addDays(20)->format('Y-m-d'),
                'time' => '11:00',
                'location' => 'Kaunas'
            ],
            [
                'title' => 'Informacinių technologijų naujovės',
                'description' => 'Konferencija apie IT naujoves.',
                'speaker' => 'Ona Onaitytė',
                'date' => now()->subDays(20)->format('Y-m-d'),
                'time' => '09:00',
                'location' => 'Klaipėda'
            ]
        ];

        foreach ($conferences as $data) {
            Conference::firstOrCreate(
                ['title' => $data['title']],
                $data
            );
        }

        Conference::factory()->count(2)->create();

        $client = User::where('email', 'client@example.com')->first();
        $conference = Conference::where(
            'title',
            'Programavimo pagrindai'
        )->first();

        if ($client && $conference) {
            $client->conferences()->syncWithoutDetaching([
                $conference->id
            ]);
        }
    }
}
