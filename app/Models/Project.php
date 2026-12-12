<?php

namespace App\Models;

use App\Observers\ProjectObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;

#[ObservedBy([ProjectObserver::class])]
class Project extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'category_id',
        'title_en',
        'title_mk',
        'description_en',
        'description_mk',
        'location',
        'image_url',
        'status',
        'invested_amount_eur',
        'target_value_eur',
        'target_return_pct',
        'progress_pct',
        'data_type',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'invested_amount_eur' => 'decimal:2',
            'target_value_eur' => 'decimal:2',
            'target_return_pct' => 'decimal:2',
            'progress_pct' => 'integer',
        ];
    }

    /**
     * Get the investment category this project belongs to.
     *
     * @return BelongsTo<InvestmentCategory, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(InvestmentCategory::class, 'category_id');
    }

    /**
     * Get the activity logs referencing this project.
     *
     * @return MorphMany<ActivityLog, $this>
     */
    public function activityLogs(): MorphMany
    {
        return $this->morphMany(ActivityLog::class, 'subject');
    }
}
