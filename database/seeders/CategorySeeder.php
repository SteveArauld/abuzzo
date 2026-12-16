<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $woodFilters = ['price', 'brand', 'power', 'motorization', 'work_capacity', 'power_supply', 'availability'];
        $generatorFilters = ['price', 'brand', 'power', 'power_supply', 'availability'];

        $categories = [
            [
                'slug' => 'holzspalter',
                'name' => 'Holzspalter',
                'name_fr' => 'Fendeuses à bois professionnelles',
                'summary' => 'Vertikale, horizontale und hydraulische Spalter für den gewerblichen Einsatz.',
                'introduction' => 'Holzspalter für Forstbetriebe, Brennholzproduzenten und den professionellen Einsatz. Die Kategorie umfasst vertikale und horizontale Modelle, hydraulische Spalter, Maschinen mit Verbrennungs- oder Elektromotor sowie Geräte für den Zapfwellenantrieb.',
                'seo_title' => 'Holzspalter für Gewerbe und Forst | Abruzzo Macchine SRL',
                'seo_description' => 'Professionelle Holzspalter: vertikal, horizontal, hydraulisch, elektrisch, mit Verbrennungsmotor oder Zapfwelle. Fachhändler für den deutschen Markt.',
                'image' => 'images/catalog/holzspalter.jpg',
                'filter_keys' => $woodFilters,
                'sort_order' => 1,
            ],
            [
                'slug' => 'holzhacksler',
                'name' => 'Holzhäcksler',
                'name_fr' => 'Broyeurs de bois et de branches',
                'summary' => 'Professionelle Häcksler für Äste, Holzreste und die Forstwirtschaft.',
                'introduction' => 'Holzhäcksler für die professionelle Zerkleinerung von Ästen und Holz. Die Kategorie umfasst thermische und dieselbetriebene Häcksler, Zapfwellenmaschinen sowie Geräte für Forst und Industrie.',
                'seo_title' => 'Holzhäcksler für Forst und Gewerbe | Abruzzo Macchine SRL',
                'seo_description' => 'Professionelle Holzhäcksler und Asthäcksler: Diesel, Zapfwelle und industrielle Ausführungen für Forstbetriebe in Deutschland.',
                'image' => 'images/catalog/holzhacksler.jpg',
                'filter_keys' => $woodFilters,
                'sort_order' => 2,
            ],
            [
                'slug' => 'saegespaltautomaten',
                'name' => 'Sägespaltautomaten',
                'name_fr' => 'Machines automatiques de sciage et de fendage',
                'summary' => 'Kombinierte Säge- und Spaltmaschinen für die Brennholzaufbereitung.',
                'introduction' => 'Sägespaltautomaten und Holzprozessoren für das Sägen und Spalten in einem Arbeitsgang. Die Kategorie umfasst hydraulische Maschinen und industrielle Anlagen zur Aufbereitung von Brennholz.',
                'seo_title' => 'Sägespaltautomaten und Holzprozessoren | Abruzzo Macchine SRL',
                'seo_description' => 'Automatische Säge-Spaltmaschinen und Prozessoren für die professionelle Brennholzaufbereitung. Technische Beratung für den deutschen Markt.',
                'image' => 'images/catalog/saegespaltautomat.jpg',
                'filter_keys' => $woodFilters,
                'sort_order' => 3,
            ],
            [
                'slug' => 'diesel-stromerzeuger',
                'name' => 'Diesel Stromerzeuger',
                'name_fr' => 'Groupes électrogènes diesel professionnels',
                'summary' => 'Dieselaggregate für Baustelle, Betrieb und Notstrom.',
                'introduction' => 'Diesel-Stromerzeuger für gewerbliche und industrielle Anwendungen. Die Kategorie umfasst einphasige und dreiphasige Aggregate, schallgedämmte Ausführungen und Maschinen für die Notstromversorgung.',
                'seo_title' => 'Diesel Stromerzeuger für Gewerbe und Industrie | Abruzzo Macchine SRL',
                'seo_description' => 'Professionelle Diesel-Stromerzeuger: dreiphasig, schallgedämmt und für die Notstromversorgung. Fachvertrieb aus Italien für Deutschland.',
                'image' => 'images/catalog/diesel-stromerzeuger.jpg',
                'filter_keys' => $generatorFilters,
                'sort_order' => 4,
            ],
        ];

        foreach ($categories as $category) {
            Category::query()->updateOrCreate(
                ['slug' => $category['slug']],
                $category,
            );
        }
    }
}
