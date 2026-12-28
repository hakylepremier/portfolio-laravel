<?php

namespace App\Filament\Resources\Projects;

use App\Enums\HomepageSection;
use App\Enums\Theme;
use App\Filament\Blocks\CaseStudyBlocks;
use App\Models\Category;
use App\Models\Project;
use App\Models\Stack;
use App\Models\Stage;
use App\Models\Type;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use ZipArchive;

/**
 * A project written as a JSON file. Photos and links are not part of it.
 * The README describes the format.
 */
class ProjectJson
{
    private const array FIELDS = ['title', 'slug', 'summary', 'description', 'published', 'order', 'section', 'theme', 'button_text', 'content'];

    /**
     * Things chosen by name: field in the file => [form field, model, name column].
     */
    private const array CHOICES = [
        'stage' => ['stage_id', Stage::class, 'name'],
        'category' => ['category_id', Category::class, 'title'],
        'types' => ['types', Type::class, 'title'],
        'stacks' => ['stacks', Stack::class, 'title'],
    ];

    public static function write(Project $project): string
    {
        $flat = fn (array $block): array => ['type' => $block['type'], ...$block['data']];

        return json_encode([
            ...Arr::only($project->attributesToArray(), self::FIELDS),
            'stage' => $project->stage->name,
            'category' => $project->category->title,
            'types' => $project->types->pluck('title')->all(),
            'stacks' => $project->stacks->pluck('title')->all(),
            'cover' => array_map($flat, $project->cover ?? []),
            'blocks' => array_map($flat, $project->blocks ?? []),
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
    }

    /**
     * Several projects as a zip, with one file for each.
     *
     * @param  Collection<int, Project>  $projects
     */
    public static function zip(Collection $projects): string
    {
        $path = tempnam(sys_get_temp_dir(), 'projects');

        try {
            $zip = new ZipArchive;
            $zip->open($path, ZipArchive::OVERWRITE);

            foreach ($projects->load(['stage', 'category', 'types', 'stacks']) as $project) {
                $zip->addFromString("{$project->slug}.json", self::write($project));
            }

            $zip->close();

            return file_get_contents($path);
        } finally {
            unlink($path);
        }
    }

    /**
     * The form fields in the file, and notes about anything that has to be done by hand.
     *
     * @return array{0: array<string, mixed>, 1: list<string>}
     *
     * @throws ValidationException when the file has mistakes
     */
    public static function read(string $json): array
    {
        $file = json_decode(preg_replace('/^\xEF\xBB\xBF/', '', $json), true);

        if (! is_array($file) || $file === [] || array_is_list($file)) {
            throw ValidationException::withMessages(['file' => json_last_error() ? 'This is not valid JSON: '.json_last_error_msg().'.' : 'The file should hold one project, between { and }.']);
        }

        self::check($file);

        $data = Arr::only($file, self::FIELDS);
        $notes = [];

        foreach (self::CHOICES as $key => [$field, $model, $column]) {
            if (! array_key_exists($key, $file)) {
                continue;
            }

            $known = $model::pluck('id', $column)->mapWithKeys(fn (string $id, string $name): array => [mb_strtolower($name) => $id]);
            [$found, $missing] = collect(Arr::wrap($file[$key]))->partition(fn (string $name): bool => $known->has(mb_strtolower($name)));

            if ($missing->isNotEmpty()) {
                $notes[] = "Not in the admin yet, so not filled in under {$key}: {$missing->join(', ')}.";
            }

            $ids = $found->map(fn (string $name): string => $known[mb_strtolower($name)])->unique()->values()->all();

            if (is_array($file[$key])) {
                $data[$field] = $ids;
            } elseif ($ids) {
                $data[$field] = $ids[0];
            }
        }

        foreach (['cover', 'blocks'] as $key) {
            if (! array_key_exists($key, $file)) {
                continue;
            }

            $data[$key] = [];

            foreach ($file[$key] ?? [] as $i => $block) {
                if ($block['type'] === 'picture' && ! (filled($block['file'] ?? null) && Storage::disk('public')->exists($block['file']))) {
                    $block['file'] = null;
                    $notes[] = 'Upload the picture for '.self::place($key, $i).' by hand.';
                }

                $data[$key][] = ['type' => $block['type'], 'data' => Arr::except($block, 'type')];
            }
        }

        return [$data, $notes];
    }

    /**
     * @param  array<string, mixed>  $file
     */
    private static function check(array $file): void
    {
        $text = ['nullable', 'string'];
        $errors = self::problems($file, [
            'title' => ['filled', 'string', 'max:255'],
            'slug' => ['filled', 'string', 'max:255', 'alpha_dash:ascii'],
            'summary' => ['filled', 'string'],
            'description' => $text,
            'content' => $text,
            'button_text' => [...$text, 'max:255'],
            'published' => ['boolean:strict'],
            'order' => ['integer', 'min:1'],
            'section' => ['nullable', Rule::in(array_column(HomepageSection::cases(), 'value'))],
            'theme' => [Rule::in(array_column(Theme::cases(), 'value'))],
            'stage' => ['filled', 'string'],
            'category' => ['filled', 'string'],
            'types' => ['list'],
            'types.*' => ['required', 'string'],
            'stacks' => ['list'],
            'stacks.*' => ['required', 'string'],
            'cover' => ['nullable', 'list', 'max:1'],
            'blocks' => ['nullable', 'list'],
        ]);

        foreach (['cover', 'blocks'] as $key) {
            $rules = self::blockRules();

            if ($key === 'cover') {
                unset($rules['text'], $rules['note']);
            }

            foreach (is_array($file[$key] ?? null) ? $file[$key] : [] as $i => $block) {
                $type = is_array($block) ? $block['type'] ?? null : null;
                $place = self::place($key, $i);

                if (! is_string($type) || ! isset($rules[$type])) {
                    $errors[] = "{$place}: the type should be one of ".implode(', ', array_keys($rules)).'.';

                    continue;
                }

                foreach (self::problems(Arr::except($block, 'type'), $rules[$type]) as $problem) {
                    $errors[] = "{$place} ({$type}): {$problem}";
                }
            }
        }

        if (is_array($file['blocks'] ?? null) && collect($file['blocks'])->where('type', 'note')->count() > 1) {
            $errors[] = 'blocks: only one note is allowed.';
        }

        if ($errors) {
            throw ValidationException::withMessages(['file' => $errors]);
        }
    }

    /**
     * The fields of every block in CaseStudyBlocks.
     *
     * @return array<string, array<string, list<mixed>>>
     */
    private static function blockRules(): array
    {
        $required = ['required', 'string'];
        $text = ['nullable', 'string'];
        $percent = ['required', 'numeric', 'between:0,100'];
        $items = ['required', 'list'];
        $caption = ['caption' => $text];

        return [
            'text' => ['heading' => $text, 'body' => $required],
            'drawing' => ['name' => ['required', Rule::in(array_keys(CaseStudyBlocks::drawings()))], ...$caption],
            'bars' => ['items' => $items, 'items.*.label' => $required, 'items.*.value' => $required, 'items.*.percent' => $percent, 'items.*.highlight' => ['boolean:strict'], ...$caption],
            'timeline' => [
                'segments' => $items, 'segments.*.label' => $required, 'segments.*.dates' => $text, 'segments.*.size' => ['required', 'numeric', 'min:1'], 'segments.*.highlight' => ['boolean:strict'],
                'markers' => ['nullable', 'list'], 'markers.*.label' => $required, 'markers.*.date' => $text, 'markers.*.position' => $percent,
                ...$caption,
            ],
            'steps' => ['items' => $items, 'items.*.label' => $required, 'items.*.detail' => $text, 'items.*.highlight' => ['boolean:strict'], ...$caption],
            'picture' => ['file' => $text, 'alt' => $required, ...$caption],
            'note' => ['body' => $required],
        ];
    }

    /**
     * What is wrong with some fields, including fields that don't exist.
     *
     * @param  array<string, mixed>  $data
     * @param  array<string, list<mixed>>  $rules
     * @return list<string>
     */
    private static function problems(array $data, array $rules): array
    {
        $unknown = array_diff(array_keys($data), array_keys($rules));

        foreach (array_filter($data, is_array(...)) as $key => $items) {
            $fields = array_filter(array_keys($rules), fn (string $rule): bool => str_starts_with($rule, "{$key}.*."));

            foreach ($fields ? array_filter($items, is_array(...)) : [] as $i => $item) {
                foreach (array_keys($item) as $field) {
                    if (! in_array("{$key}.*.{$field}", $fields, true)) {
                        $unknown[] = "{$key}.{$i}.{$field}";
                    }
                }
            }
        }

        return [
            ...array_map(fn (string $key): string => "There is no field called {$key}.", array_values($unknown)),
            ...Validator::make($data, $rules, ['in' => 'The :attribute should be one of: :values.'])->errors()->all(),
        ];
    }

    private static function place(string $key, int|string $i): string
    {
        return $key === 'cover' ? 'cover' : 'block '.((int) $i + 1);
    }
}
