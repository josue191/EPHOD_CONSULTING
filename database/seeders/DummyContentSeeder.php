<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DummyContentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Service de test
        \App\Models\Service::updateOrCreate(['title_fr' => 'Conseil en Stratégie'], [
            'title_en' => 'Strategy Consulting',
            'description_fr' => 'Démonstration de description pour le conseil en stratégie.',
            'description_en' => 'Strategy consulting description demo.',
            'icon_class' => 'fas fa-chart-line'
        ]);

        // Projet de test
        \App\Models\Realisation::updateOrCreate(['title_fr' => 'Lancement KoboReport'], [
            'title_en' => 'KoboReport Launch',
            'client_name' => 'Kobo Corp',
            'description_fr' => 'Projet de démonstration.',
            'description_en' => 'Demo project.',
            'status' => 'COMPLETED'
        ]);

        // Consultant de test
        \App\Models\Consultant::updateOrCreate(['nom' => 'Jean Dupont'], [
            'poste_fr' => 'Consultant Senior',
            'poste_en' => 'Senior Consultant',
            'bio_fr' => 'Expert en stratégie.',
            'bio_en' => 'Strategy expert.'
        ]);
    }
}
