<?php

namespace App\Http\Controllers;

use App\Enums\Theme;
use App\Filament\Blocks\CaseStudyBlocks;
use App\Models\Project;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

/**
 * Parts of the website on their own, shown inside the admin panel.
 */
class PreviewController extends Controller
{
    public function drawing(Request $request, string $drawing): View
    {
        abort_unless(array_key_exists($drawing, CaseStudyBlocks::drawings()), 404);

        return view('preview.drawing', [
            'drawing' => $drawing,
            'theme' => Theme::tryFrom($request->string('theme')->value()) ?? Theme::Dark,
        ]);
    }

    public function homepage(Project $project): View
    {
        return view('preview.homepage', ['project' => $project]);
    }
}
