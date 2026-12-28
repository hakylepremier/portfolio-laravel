<?php

namespace App\Models;

use Database\Factories\LinkFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['title', 'url', 'link_type_id', 'project_id', 'order'])]
class Link extends Model
{
    /** @use HasFactory<LinkFactory> */
    use HasFactory, HasUlids;

    /**
     * @return BelongsTo<Project, $this>
     */
    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    /**
     * @return BelongsTo<LinkType, $this>
     */
    public function link_type(): BelongsTo
    {
        return $this->belongsTo(LinkType::class);
    }
}
