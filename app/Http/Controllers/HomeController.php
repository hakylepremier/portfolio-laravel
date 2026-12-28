<?php

namespace App\Http\Controllers;

use App\Enums\HomepageSection;
use App\Models\Project;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        if (config('app.under_construction')) {
            return view('construction');
        }

        $projects = Project::published()->whereNotNull('section')->get();

        return view('pages.home', [
            'work' => $projects->where('section', HomepageSection::Main),
            'side' => $projects->where('section', HomepageSection::Side),
        ]);
    }
}
