<?php

namespace App\Observers;

use App\Models\ActivityLog;
use App\Models\Project;
use App\Models\User;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;

class ProjectObserver
{
    /**
     * Handle the Project "updated" event.
     */
    public function updated(Project $project): void
    {
        $actor = Auth::user();

        if (! $actor instanceof User || $actor->role !== 'admin') {
            return;
        }

        $changes = Arr::except($project->getChanges(), ['updated_at']);

        if ($changes === []) {
            return;
        }

        $before = [];

        foreach (array_keys($changes) as $attribute) {
            $before[$attribute] = $project->getOriginal($attribute);
        }

        if ($project->wasChanged('status') && $project->status === 'completed') {
            $action = 'project.completed';
            $descriptionEn = "{$actor->name} marked {$project->title_en} as completed ({$project->progress_pct}%).";
            $descriptionMk = "{$actor->name} го означи проектот {$project->title_mk} како завршен ({$project->progress_pct}%).";
        } elseif ($project->wasChanged('progress_pct') && count($changes) === 1) {
            $previousProgress = $before['progress_pct'] ?? 0;
            $action = 'project.progress_updated';
            $descriptionEn = "{$actor->name} updated {$project->title_en} progress from {$previousProgress}% to {$project->progress_pct}%.";
            $descriptionMk = "{$actor->name} го ажурираше напредокот на {$project->title_mk} од {$previousProgress}% на {$project->progress_pct}%.";
        } else {
            $changedFields = implode(', ', array_keys($changes));
            $action = 'project.updated';
            $descriptionEn = "{$actor->name} updated project {$project->title_en} ({$changedFields}).";
            $descriptionMk = "{$actor->name} го ажурираше проектот {$project->title_mk} ({$changedFields}).";
        }

        ActivityLog::query()->create([
            'actor_id' => $actor->id,
            'subject_type' => Project::class,
            'subject_id' => $project->id,
            'action' => $action,
            'description_en' => $descriptionEn,
            'description_mk' => $descriptionMk,
            'metadata' => [
                'project_title' => $project->title_en,
                'changed_fields' => array_keys($changes),
                'before' => $before,
                'after' => $changes,
            ],
        ]);
    }
}
