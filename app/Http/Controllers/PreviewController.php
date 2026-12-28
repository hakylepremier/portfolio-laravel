<?php

namespace App\Http\Controllers;

use App\Enums\Theme;
use App\Filament\Blocks\CaseStudyBlocks;
use App\Models\Project;
use App\Models\Stack;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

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

    /**
     * The page of a project as it is in the admin form.
     */
    public function project(string $key): View
    {
        return view('pages.projects.show', ['project' => $this->kept($key)]);
    }

    /**
     * Its part of the homepage.
     */
    public function homepage(string $key): View
    {
        return view('preview.homepage', ['project' => $this->kept($key)]);
    }

    /**
     * Keep an unsaved project in a file for an hour, for the person who is editing it.
     *
     * @param  array{id: ?string, fields: array<string, mixed>, stacks: list<string>}  $project
     * @return array{project: string, homepage: string}
     */
    public static function keep(array $project): array
    {
        $key = $project['id'] ?? 'new';
        Cache::store('file')->put(self::cacheKey($key), $project, now()->addHour());

        return [
            'project' => route('preview.project', $key, absolute: false),
            'homepage' => route('preview.homepage', $key, absolute: false),
        ];
    }

    private function kept(string $key): Project
    {
        $kept = Cache::store('file')->get(self::cacheKey($key)) ?? abort(404);
        $project = Project::with(['links.link_type'])->find($kept['id']) ?? (new Project)->setRelation('links', collect());

        $project->fill(array_filter($kept['fields'], fn (mixed $value, string $field): bool => $value !== null || ! in_array($field, ['theme', 'published']), ARRAY_FILTER_USE_BOTH));
        $project->slug = $project->slug ?: 'preview';

        return $project->setRelation('stacks', Stack::findMany($kept['stacks']));
    }

    private static function cacheKey(string $key): string
    {
        return 'project-preview:'.auth()->id().":{$key}";
    }
}
