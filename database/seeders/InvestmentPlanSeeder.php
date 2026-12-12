<?php

namespace Database\Seeders;

use App\Models\InvestmentCategory;
use App\Models\InvestmentPlan;
use App\Models\PlanAllocation;
use App\Models\User;
use Illuminate\Database\Seeder;

class InvestmentPlanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $investor = User::query()
            ->where('email', 'investor@rem.mk')
            ->firstOrFail();

        $totalCapitalEur = '150000.00';

        $plan = InvestmentPlan::query()->updateOrCreate(
            [
                'user_id' => $investor->id,
                'status' => 'submitted',
            ],
            [
                'total_capital_eur' => $totalCapitalEur,
                'submitted_at' => now()->subDays(2),
                'reviewed_by' => null,
                'admin_notes' => null,
            ],
        );

        $categoriesBySlug = InvestmentCategory::query()
            ->pluck('id', 'slug');

        $allocations = [
            [
                'slug' => 'construction',
                'percentage' => '40.00',
                'allocated_amount_eur' => '60000.00',
            ],
            [
                'slug' => 'property-acquisition-renovation',
                'percentage' => '35.00',
                'allocated_amount_eur' => '52500.00',
            ],
            [
                'slug' => 'apartment-furnishing-rental',
                'percentage' => '25.00',
                'allocated_amount_eur' => '37500.00',
            ],
        ];

        foreach ($allocations as $allocation) {
            PlanAllocation::query()->updateOrCreate(
                [
                    'investment_plan_id' => $plan->id,
                    'category_id' => $categoriesBySlug->get($allocation['slug']),
                ],
                [
                    'percentage' => $allocation['percentage'],
                    'allocated_amount_eur' => $allocation['allocated_amount_eur'],
                ],
            );
        }
    }
}
