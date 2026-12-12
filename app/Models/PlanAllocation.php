<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PlanAllocation extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'investment_plan_id',
        'category_id',
        'percentage',
        'allocated_amount_eur',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'percentage' => 'decimal:2',
            'allocated_amount_eur' => 'decimal:2',
        ];
    }

    /**
     * Get the investment plan this allocation belongs to.
     *
     * @return BelongsTo<InvestmentPlan, $this>
     */
    public function investmentPlan(): BelongsTo
    {
        return $this->belongsTo(InvestmentPlan::class, 'investment_plan_id');
    }

    /**
     * Get the investment category for this allocation.
     *
     * @return BelongsTo<InvestmentCategory, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(InvestmentCategory::class, 'category_id');
    }
}
