<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SiteSettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            [
                'key' => 'contact_email',
                'value' => 'contact@ephodconsulting.com',
                'label' => 'Email de Contact',
                'type' => 'text',
            ],
            [
                'key' => 'contact_phone',
                'value' => '+243 812 345 678',
                'label' => 'Téléphone',
                'type' => 'text',
            ],
            [
                'key' => 'contact_address',
                'value' => 'Kinshasa, RDC - Avenue de la Nation, Gombe',
                'label' => 'Adresse Physique',
                'type' => 'textarea',
            ],
            [
                'key' => 'facebook_url',
                'value' => 'https://facebook.com/ephodconsulting',
                'label' => 'Lien Facebook',
                'type' => 'text',
            ],
            [
                'key' => 'linkedin_url',
                'value' => 'https://linkedin.com/company/ephod-consulting',
                'label' => 'Lien LinkedIn',
                'type' => 'text',
            ],
            [
                'key' => 'twitter_url',
                'value' => 'https://twitter.com/ephodconsulting',
                'label' => 'Lien Twitter/X',
                'type' => 'text',
            ],
            [
                'key' => 'hero_title',
                'value' => 'EXPERTISE EN PLANIFICATION HUMANITAIRE ET OPERATIONNALISATION DU DEVELOPPEMENT',
                'label' => 'Titre du Hero (Slogan)',
                'type' => 'text',
            ],
            [
                'key' => 'hero_image',
                'value' => '',
                'label' => 'Image de fond du Hero',
                'type' => 'image',
            ],
            // ── Section À Propos ─────────────────────────────────────────────
            [
                'key' => 'about_description',
                'value' => "EPHOD Consulting est un cabinet de consultance congolais spécialisé dans l'évaluation indépendante...",
                'label' => 'Description (Qui sommes-nous)',
                'type' => 'textarea',
            ],
            [
                'key' => 'about_mission',
                'value' => "Fort d'une approche méthodologique rigoureuse et alignée sur les standards internationaux...",
                'label' => 'Notre Mission',
                'type' => 'textarea',
            ],
            // ── Infos Légales ────────────────────────────────────────────────
            [
                'key' => 'legal_rccm',
                'value' => 'CD/KNG/RCCM/25-B-03958',
                'label' => 'N° RCCM',
                'type' => 'text',
            ],
            [
                'key' => 'legal_id_nat',
                'value' => '01-H5300-N88322C',
                'label' => 'ID National',
                'type' => 'text',
            ],
            [
                'key' => 'legal_id_fisc',
                'value' => 'A2559012X',
                'label' => 'N° Impôt (ID Fiscal)',
                'type' => 'text',
            ],
            [
                'key' => 'legal_inpp',
                'value' => '166976',
                'label' => 'N° INPP',
                'type' => 'text',
            ],
            [
                'key' => 'legal_ungm',
                'value' => '1175536',
                'label' => 'N° UNGM (Nations Unies)',
                'type' => 'text',
            ],
            // ── Coordonnées Bancaires ────────────────────────────────────────
            [
                'key' => 'bank_name',
                'value' => 'EPHOD CONSULTING SARL',
                'label' => 'Nom de la Banque / Compte',
                'type' => 'text',
            ],
            [
                'key' => 'bank_account',
                'value' => '00011-15066-62002620265-77 USD',
                'label' => 'Numéro de Compte',
                'type' => 'text',
            ],
        ];

        foreach ($settings as $setting) {
            \App\Models\Setting::updateOrCreate(['key' => $setting['key']], $setting);
        }
    }
}
