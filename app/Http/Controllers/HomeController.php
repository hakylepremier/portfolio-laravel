<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        if (config('app.under_construction')) {
            return view('construction');
        }

        return view('pages.home', [
            'projects' => Project::published()->with('links.link_type')->limit(2)->get(),
        ]);
    }
}
