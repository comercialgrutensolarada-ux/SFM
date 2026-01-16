<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Service;
use Illuminate\Support\Str;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $services = [
            [
                
                'name' => 'Unterhaltsreinigung',
                'description' => 'Regelmäßige, professionelle Reinigung Ihrer Räumlichkeiten mit höchsten Standards für Hygiene und Sauberkeit. Egal ob täglich, wöchentlich oder monatlich - wir passen uns Ihren Anforderungen an.',
                'order' => 1,
            ],
            [
                'name' => 'Industriereinigung',
                'description' => 'Spezialisierte Reinigung für komplexe industrielle Umgebungen mit besonderen Anforderungen. Wir verfügen über das Fachwissen und die Ausrüstung für anspruchsvollste Reinigungsaufgaben.',
                'order' => 2,
            ],
            [
                'name' => 'Büro & Praxisreinigung',
                'description' => 'Hochwertige Reinigung für professionelle Büros, Ärztliche Praxen und Kanzleien. Wir sorgen für eine hygienische und repräsentative Umgebung für Ihre Mitarbeiter und Kunden.',
                'order' => 3,
            ],
            [
                'name' => 'Gastronomiereinigung',
                'description' => 'Professionelle Reinigung und Hygienemanagement für Restaurants, Gaststätten und Catering-Betriebe. Wir erfüllen alle gesetzlichen Hygienevorschriften und -standards.',
                'order' => 4,
            ],
            [
                'name' => 'Facility Management',
                'description' => 'Umfassende Koordination und Verwaltung aller Facility Services unter einem Dach. Wir kümmern uns um alle Aspekte der Gebäudewartung und überwachen Qualität, Kosten und Zeitplanung.',
                'order' => 5,
            ],
        ];

        foreach ($services as $service) {
            Service::create([
                'name' => $service['name'],
                'description' => $service['description'],
                'icon' => '', // Campo vazio conforme solicitado
                'image' => '', // Campo vazio conforme solicitado
                'slug' => Str::slug($service['name']),
                'order' => $service['order'],
                'is_active' => true,
            ]);
        }
    }
}