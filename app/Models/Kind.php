<?php

namespace App\Models;

use Database\Factories\KindFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['title', 'slug', 'description', 'order'])]
class Kind extends Model
{
    /** @use HasFactory<KindFactory> */
    use HasFactory, HasUlids;

    /**
     * @return HasMany<Stack, $this>
     */
    public function stacks(): HasMany
    {
        return $this->hasMany(Stack::class);
    }
}
