<?php

namespace Database\Seeders;

use App\Models\InvestmentCategory;
use Illuminate\Database\Seeder;

class InvestmentCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'slug' => 'property-acquisition-rental-resale',
                'name_en' => 'Property Acquisition (Rental & Resale)',
                'name_mk' => 'Набавка на недвижности (Изнајмување и препродажба)',
                'description_en' => 'Acquisition of prime residential and commercial properties in high-demand Skopje and Ohrid neighborhoods for steady rental yield and long-term capital appreciation.',
                'description_mk' => 'Набавка на атрактивни станбени и деловни единици во барани локации во Скопје и Охрид за стабилен приход од закупнина и долгорочен раст на вредноста.',
                'historical_return_pct' => '10.50',
                'is_active' => true,
            ],
            [
                'slug' => 'property-acquisition-renovation',
                'name_en' => 'Property Acquisition for Renovation',
                'name_mk' => 'Набавка на недвижности за реновирање',
                'description_en' => 'Purchasing undervalued urban properties, executing turnkey architectural renovations, and repositioning them for premium resale or executive leasing.',
                'description_mk' => 'Откуп на потценети урбани недвижности, комплетно архитектонско реновирање и позиционирање за премиум продажба или долгорочно изнајмување.',
                'historical_return_pct' => '13.25',
                'is_active' => true,
            ],
            [
                'slug' => 'equities',
                'name_en' => 'Equities',
                'name_mk' => 'Акции и хартии од вредност',
                'description_en' => 'Diversified exposure to regional and European listed real estate investment trusts (REITs) and blue-chip equities designed to balance portfolio liquidity.',
                'description_mk' => 'Диверзифицирана изложеност на регионални и европски берзански фондови за недвижности (REIT) и стабилни акции за балансирана ликвидност на портфолиото.',
                'historical_return_pct' => '8.75',
                'is_active' => true,
            ],
            [
                'slug' => 'businesses',
                'name_en' => 'Businesses',
                'name_mk' => 'Бизнис инвестиции',
                'description_en' => 'Direct private equity participations in cash-generative Macedonian hospitality, property management, and real estate service enterprises.',
                'description_mk' => 'Директни приватни капитални учества во профитабилни македонски компании од угостителството, управувањето со имот и услужниот сектор.',
                'historical_return_pct' => '14.00',
                'is_active' => true,
            ],
            [
                'slug' => 'construction',
                'name_en' => 'Construction',
                'name_mk' => 'Градежништво',
                'description_en' => 'Ground-up residential and mixed-use development projects in Skopje and Ohrid capturing full development margin from land acquisition through delivery.',
                'description_mk' => 'Изградба на нови станбени и станбено-деловни објекти во Скопје и Охрид со највисок потенцијал за поврат низ целиот развоен циклус.',
                'historical_return_pct' => '15.50',
                'is_active' => true,
            ],
            [
                'slug' => 'apartment-furnishing-rental',
                'name_en' => 'Apartment Furnishing & Rental',
                'name_mk' => 'Опремување и изнајмување станови',
                'description_en' => 'Interior design, turnkey furnishing, and full-service short- and long-term rental operations for high-occupancy Skopje city and Ohrid lakefront apartments.',
                'description_mk' => 'Ентериерно уредување, комплетно опремување и професионално управување со краткорочно и долгорочно изнајмување на станови во Скопје и Охрид.',
                'historical_return_pct' => '11.40',
                'is_active' => true,
            ],
        ];

        foreach ($categories as $attributes) {
            InvestmentCategory::query()->updateOrCreate(
                ['slug' => $attributes['slug']],
                $attributes,
            );
        }
    }
}
