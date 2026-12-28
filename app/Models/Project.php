<?php

namespace App\Models;

use App\Enums\HomepageSection;
use App\Enums\Theme;
use App\Observers\ProjectObserver;
use Database\Factories\ProjectFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

#[Fillable(['title', 'slug', 'photo', 'summary', 'description', 'stage_id', 'category_id', 'published', 'content', 'order', 'section', 'theme', 'button_text', 'cover', 'blocks'])]
#[ObservedBy(ProjectObserver::class)]
class Project extends Model
{
    /** @use HasFactory<ProjectFactory> */
    use HasFactory, HasUlids;

    protected $attributes = [
        'published' => true,
        'theme' => 'dark',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'published' => 'boolean',
            'photo' => 'array',
            'section' => HomepageSection::class,
            'theme' => Theme::class,
            'cover' => 'array',
            'blocks' => 'array',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * Only the projects that are visible on the website, highest order first.
     *
     * @param  Builder<Project>  $query
     */
    #[Scope]
    protected function published(Builder $query): void
    {
        $query->where('published', true)->orderByDesc('order')->orderBy('id');
    }

    /**
     * Whether there is something to read on the project's own page.
     */
    public function hasStory(): bool
    {
        return filled($this->blocks) || filled($this->content);
    }

    /**
     * The case study split into parts. A text block with a heading starts a new part.
     *
     * @return Collection<int, array{heading: ?string, blocks: list<array{type: string, data: array<string, mixed>}>}>
     */
    public function parts(): Collection
    {
        $parts = [];

        foreach ($this->blocks ?? [] as $block) {
            if ($block['type'] === 'note') {
                continue;
            }

            $heading = $block['data']['heading'] ?? null;

            if ($parts === [] || filled($heading)) {
                $parts[] = ['heading' => $heading, 'blocks' => []];
            }

            $parts[array_key_last($parts)]['blocks'][] = $block;
        }

        return collect($parts);
    }

    /**
     * The small print at the end of the case study.
     */
    public function note(): ?string
    {
        return collect($this->blocks)->firstWhere('type', 'note')['data']['body'] ?? null;
    }

    /**
     * The project after this one in the same part of the homepage, going back to the first after the last.
     */
    public function next(): ?self
    {
        if (! $this->section) {
            return null;
        }

        $projects = self::query()->published()->where('section', $this->section)->get()->filter->hasStory()->values();
        $position = $projects->search(fn (self $project): bool => $project->is($this));
        $next = $projects->get($position === false ? 0 : ($position + 1) % $projects->count());

        return $next?->is($this) ? null : $next;
    }

    /**
     * @return BelongsTo<Stage, $this>
     */
    public function stage(): BelongsTo
    {
        return $this->belongsTo(Stage::class);
    }

    /**
     * @return BelongsTo<Category, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * @return BelongsToMany<Type, $this>
     */
    public function types(): BelongsToMany
    {
        return $this->belongsToMany(Type::class);
    }

    /**
     * @return BelongsToMany<Stack, $this>
     */
    public function stacks(): BelongsToMany
    {
        return $this->belongsToMany(Stack::class);
    }

    /**
     * @return HasMany<Link, $this>
     */
    public function links(): HasMany
    {
        return $this->hasMany(Link::class);
    }
}
