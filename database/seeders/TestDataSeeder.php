<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Offre;

class TestDataSeeder extends Seeder
{
    public function run(): void
    {
        Offre::create([
            'position_fr' => 'Développeur Fullstack React/Laravel',
            'position_en' => 'Fullstack React/Laravel Developer',
            'description_fr' => 'Nous recherchons un développeur passionné pour rejoindre notre équipe technique.',
            'description_en' => 'We are looking for a passionate developer to join our technical team.',
            'contract_type' => 'CDI',
            'deadline' => now()->addDays(30),
        ]);

        Offre::create([
            'position_fr' => 'Consultant en Stratégie Junior',
            'position_en' => 'Junior Strategy Consultant',
            'description_fr' => 'Participez à la transformation digitale de nos clients.',
            'description_en' => 'Participate in the digital transformation of our clients.',
            'contract_type' => 'Stage',
            'deadline' => now()->addDays(15),
        ]);
    }
}
