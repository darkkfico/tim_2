<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class InvestmentCategory extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'slug',
        'name_en',
        'name_mk',
        'description_en',
        'description_mk',
        'historical_return_pct',
        'is_active',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'historical_return_pct' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Get the plan allocations for this category.
     *
     * @return HasMany<PlanAllocation, $this>
     */
    public function planAllocations(): HasMany
    {
        return $this->hasMany(PlanAllocation::class, 'category_id');
    }

    /**
     * Get the projects in this category.
     *
     * @return HasMany<Project, $this>
     */
    public function projects(): HasMany
    {
        return $this->hasMany(Project::class, 'category_id');
    }

    /**
     * Get the investment plans allocated to this category.
     *
     * @return BelongsToMany<InvestmentPlan, $this>
     */
    public function investmentPlans(): BelongsToMany
    {
        return $this->belongsToMany(InvestmentPlan::class, 'plan_allocations', 'category_id', 'investment_plan_id')
            ->withPivot(['percentage', 'allocated_amount_eur'])
            ->withTimestamps();
    }
}
