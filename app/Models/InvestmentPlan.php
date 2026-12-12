<?php

namespace App\Models;

use App\Observers\InvestmentPlanObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

#[ObservedBy([InvestmentPlanObserver::class])]
class InvestmentPlan extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'total_capital_eur',
        'status',
        'submitted_at',
        'reviewed_by',
        'admin_notes',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'total_capital_eur' => 'decimal:2',
            'submitted_at' => 'datetime',
        ];
    }

    /**
     * Get the investor who owns this plan.
     *
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Get the admin user who reviewed this plan.
     *
     * @return BelongsTo<User, $this>
     */
    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    /**
     * Get the category allocations for this plan.
     *
     * @return HasMany<PlanAllocation, $this>
     */
    public function allocations(): HasMany
    {
        return $this->hasMany(PlanAllocation::class, 'investment_plan_id');
    }

    /**
     * Get the investment categories associated with this plan.
     *
     * @return BelongsToMany<InvestmentCategory, $this>
     */
    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(InvestmentCategory::class, 'plan_allocations', 'investment_plan_id', 'category_id')
            ->withPivot(['percentage', 'allocated_amount_eur'])
            ->withTimestamps();
    }

    /**
     * Get the activity logs referencing this investment plan.
     *
     * @return MorphMany<ActivityLog, $this>
     */
    public function activityLogs(): MorphMany
    {
        return $this->morphMany(ActivityLog::class, 'subject');
    }
}
