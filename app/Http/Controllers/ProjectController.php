<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    /**
     * Drafts are hidden from everyone except the admin, who can preview them.
     */
    public function show(Request $request, Project $project): View
    {
        abort_unless($project->published || $request->user()?->hasRole('Super Admin'), 404);

        return view('pages.projects.show', [
            'project' => $project->load(['category', 'links.link_type', 'stacks']),
        ]);
    }
}
