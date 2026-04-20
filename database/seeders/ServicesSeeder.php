<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Service;
use Illuminate\Support\Facades\DB;

class ServicesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Nettoyer la table avant d'insérer
        DB::table('services')->truncate();

        $services = [
            [
                'title_fr' => 'Études & Évaluations',
                'description_fr' => 'Études de base, évaluations mi-parcours, finales, évaluations rapides multisectorielles (MSNA/ERM), analyses de marché et chaînes de valeur.',
                'icon_class' => 'Search',
            ],
            [
                'title_fr' => 'Formations & Renforcement de Capacités',
                'description_fr' => 'Formations thématiques dans le domaine humanitaire, développement et social, renforcement des capacités institutionnelles et diagnostics organisationnels.',
                'icon_class' => 'GraduationCap',
            ],
            [
                'title_fr' => 'Suivi & Évaluation',
                'description_fr' => 'Conception de systèmes MEAL, planification stratégique, cadres logiques, théories du changement et appui au cycle de projet.',
                'icon_class' => 'BarChart3',
            ],
            [
                'title_fr' => 'Protection & Genre',
                'description_fr' => 'Intégration des dimensions transversales : genre, protection, inclusion sociale, redevabilité (AAP) et analyse de sensibilité aux conflits.',
                'icon_class' => 'ShieldCheck',
            ],
            [
                'title_fr' => 'Interventions Cash & Transferts',
                'description_fr' => 'Appui aux interventions cash (Mobile Money, Cash Express, Rémittences), post distribution monitoring (PDM) et analyse des risques de protection liés aux TEUM.',
                'icon_class' => 'Banknote',
            ],
            [
                'title_fr' => 'Logistique en Zones Complexes',
                'description_fr' => 'Livraison de biens et services dans les zones difficiles d\'accès pour les acteurs humanitaires, le secteur privé et les services étatiques.',
                'icon_class' => 'Truck',
            ],
        ];

        foreach ($services as $service) {
            Service::create($service);
        }
    }
}
