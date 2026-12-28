<?php

namespace App\Observers;

use App\Models\Project;
use Illuminate\Support\Facades\Storage;

class ProjectObserver
{
    /**
     * Delete photos that were removed or replaced.
     */
    public function updated(Project $project): void
    {
        $removed = array_diff($project->getOriginal('photo') ?? [], $project->photo ?? []);

        Storage::disk('public')->delete(array_values($removed));
    }

    public function deleted(Project $project): void
    {
        Storage::disk('public')->delete($project->photo ?? []);
    }
}
