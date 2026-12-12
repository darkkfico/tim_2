<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\InvestmentPlan;
use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Seeder;

class ActivityLogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::query()
            ->where('email', 'admin@rem.mk')
            ->firstOrFail();

        $investor = User::query()
            ->where('email', 'investor@rem.mk')
            ->firstOrFail();

        $plan = InvestmentPlan::query()
            ->where('user_id', $investor->id)
            ->where('status', 'submitted')
            ->firstOrFail();

        $vodnoProject = Project::query()
            ->where('title_en', 'Vodno Panorama Residences')
            ->firstOrFail();

        $debarMaaloProject = Project::query()
            ->where('title_en', 'Debar Maalo Heritage Townhouse Renovation')
            ->firstOrFail();

        $logs = [
            [
                'actor_id' => $investor->id,
                'subject_type' => InvestmentPlan::class,
                'subject_id' => $plan->id,
                'action' => 'plan.submitted',
                'description_en' => 'Marko Petrovski submitted a €150,000.00 investment allocation plan across 3 categories.',
                'description_mk' => 'Марко Петровски поднесе инвестициски план за распределба од 150.000,00 € низ 3 категории.',
                'metadata' => [
                    'total_capital_eur' => '150000.00',
                    'allocations_count' => 3,
                    'status' => 'submitted',
                ],
                'created_at' => now()->subDays(2),
            ],
            [
                'actor_id' => $admin->id,
                'subject_type' => Project::class,
                'subject_id' => $vodnoProject->id,
                'action' => 'project.progress_updated',
                'description_en' => 'Filip Dimitrov updated Vodno Panorama Residences progress from 65% to 72%.',
                'description_mk' => 'Филип Димитров го ажурираше напредокот на Резиденции Водно Панорама од 65% на 72%.',
                'metadata' => [
                    'project_title' => $vodnoProject->title_en,
                    'previous_progress_pct' => 65,
                    'new_progress_pct' => 72,
                ],
                'created_at' => now()->subDay(),
            ],
            [
                'actor_id' => $admin->id,
                'subject_type' => Project::class,
                'subject_id' => $debarMaaloProject->id,
                'action' => 'project.completed',
                'description_en' => 'Filip Dimitrov marked Debar Maalo Heritage Townhouse Renovation as completed (100%).',
                'description_mk' => 'Филип Димитров го означи проектот Реновирање на градска куќа во Дебар Маало како завршен (100%).',
                'metadata' => [
                    'project_title' => $debarMaaloProject->title_en,
                    'previous_status' => 'active',
                    'new_status' => 'completed',
                    'progress_pct' => 100,
                ],
                'created_at' => now()->subHours(6),
            ],
        ];

        foreach ($logs as $attributes) {
            ActivityLog::query()->updateOrCreate(
                [
                    'action' => $attributes['action'],
                    'subject_type' => $attributes['subject_type'],
                    'subject_id' => $attributes['subject_id'],
                ],
                $attributes,
            );
        }
    }
}
