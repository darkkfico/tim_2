<?php

namespace App\Observers;

use App\Models\ActivityLog;
use App\Models\InvestmentPlan;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class InvestmentPlanObserver
{
    /**
     * Handle the InvestmentPlan "updating" event.
     */
    public function updating(InvestmentPlan $investmentPlan): void
    {
        $actor = Auth::user();

        if (! $actor instanceof User || $actor->role !== 'admin') {
            return;
        }

        if ($investmentPlan->isDirty('status') && $investmentPlan->status === 'reviewed' && $investmentPlan->reviewed_by === null) {
            $investmentPlan->reviewed_by = $actor->id;
        }
    }

    /**
     * Handle the InvestmentPlan "updated" event.
     */
    public function updated(InvestmentPlan $investmentPlan): void
    {
        $actor = Auth::user();

        if (! $actor instanceof User || $actor->role !== 'admin') {
            return;
        }

        if (! $investmentPlan->wasChanged('status') || $investmentPlan->status !== 'reviewed') {
            return;
        }

        $investorName = $investmentPlan->user?->name ?? 'Investor #'.$investmentPlan->user_id;
        $formattedCapitalEn = number_format((float) $investmentPlan->total_capital_eur, 2, '.', ',');
        $formattedCapitalMk = number_format((float) $investmentPlan->total_capital_eur, 2, ',', '.');

        ActivityLog::query()->create([
            'actor_id' => $actor->id,
            'subject_type' => InvestmentPlan::class,
            'subject_id' => $investmentPlan->id,
            'action' => 'plan.reviewed',
            'description_en' => "{$actor->name} marked {$investorName}'s €{$formattedCapitalEn} investment plan as reviewed.",
            'description_mk' => "{$actor->name} го означи инвестицискиот план од {$formattedCapitalMk} € на {$investorName} како прегледан.",
            'metadata' => [
                'previous_status' => $investmentPlan->getOriginal('status'),
                'new_status' => $investmentPlan->status,
                'total_capital_eur' => (string) $investmentPlan->total_capital_eur,
                'reviewed_by' => $investmentPlan->reviewed_by,
                'admin_notes' => $investmentPlan->admin_notes,
            ],
        ]);
    }
}
