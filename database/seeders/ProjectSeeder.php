<?php

namespace Database\Seeders;

use App\Models\InvestmentCategory;
use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categoriesBySlug = InvestmentCategory::query()
            ->pluck('id', 'slug');

        $projects = [
            [
                'category_id' => $categoriesBySlug->get('construction'),
                'title_en' => 'Vodno Panorama Residences',
                'title_mk' => 'Резиденции Водно Панорама',
                'description_en' => 'Boutique 18-unit luxury residential building on the slopes of Vodno featuring energy-efficient A+ facades, underground parking, and panoramic views over Skopje.',
                'description_mk' => 'Бутик луксузен станбен објект со 18 единици на падините на Водно со енергетски ефикасна А+ фасада, подземен паркинг и панорамски поглед кон Скопје.',
                'location' => 'Vodno, Skopje',
                'image_url' => 'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?auto=format&fit=crop&w=1200&q=80',
                'status' => 'active',
                'invested_amount_eur' => '485000.00',
                'target_value_eur' => '650000.00',
                'target_return_pct' => '15.50',
                'progress_pct' => 72,
                'data_type' => 'actual',
            ],
            [
                'category_id' => $categoriesBySlug->get('apartment-furnishing-rental'),
                'title_en' => 'Ohrid Lakefront Boutique Suites',
                'title_mk' => 'Охридски крајезерски бутик апартмани',
                'description_en' => 'Turnkey interior furnishing and managed hospitality launch of six premium lakefront suites along the Ohrid promenade targeting peak seasonal tourism yields.',
                'description_mk' => 'Комплетно ентериерно опремување и управување со шест премиум апартмани на охридското крајбрежје насочени кон висока сезонска исполнетост.',
                'location' => 'Kej Makedonija, Ohrid',
                'image_url' => 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1200&q=80',
                'status' => 'active',
                'invested_amount_eur' => '190000.00',
                'target_value_eur' => '245000.00',
                'target_return_pct' => '11.80',
                'progress_pct' => 58,
                'data_type' => 'target',
            ],
            [
                'category_id' => $categoriesBySlug->get('property-acquisition-renovation'),
                'title_en' => 'Debar Maalo Heritage Townhouse Renovation',
                'title_mk' => 'Реновирање на градска куќа во Дебар Маало',
                'description_en' => 'Complete structural restoration and contemporary interior conversion of a central Debar Maalo townhouse into four executive residences, fully leased upon completion.',
                'description_mk' => 'Целосна структурна реставрација и модерна адаптација на градска куќа во центарот на Дебар Маало во четири ексклузивни станови, целосно издадени по завршувањето.',
                'location' => 'Debar Maalo, Skopje',
                'image_url' => 'https://images.unsplash.com/photo-1512917774080-9991f1c4c750?auto=format&fit=crop&w=1200&q=80',
                'status' => 'completed',
                'invested_amount_eur' => '310000.00',
                'target_value_eur' => '398000.00',
                'target_return_pct' => '13.40',
                'progress_pct' => 100,
                'data_type' => 'historical',
            ],
            [
                'category_id' => $categoriesBySlug->get('property-acquisition-rental-resale'),
                'title_en' => 'Aerodrom Urban Rental Portfolio',
                'title_mk' => 'Урбано портфолио за изнајмување Аеродром',
                'description_en' => 'Simulated multi-apartment acquisition model across modern residential complexes in Aerodrom designed for steady corporate and expatriate rental income.',
                'description_mk' => 'Симулиран модел за набавка на повеќе станови во модерни станбени комплекси во Аеродром наменет за стабилен корпоративен приход од закупнина.',
                'location' => 'Aerodrom, Skopje',
                'image_url' => 'https://images.unsplash.com/photo-1545324418-cc1a3fa10c00?auto=format&fit=crop&w=1200&q=80',
                'status' => 'active',
                'invested_amount_eur' => '260000.00',
                'target_value_eur' => '320000.00',
                'target_return_pct' => '10.25',
                'progress_pct' => 35,
                'data_type' => 'simulated',
            ],
        ];

        foreach ($projects as $attributes) {
            Project::query()->updateOrCreate(
                ['title_en' => $attributes['title_en']],
                $attributes,
            );
        }
    }
}
