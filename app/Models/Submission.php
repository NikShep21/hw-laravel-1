<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Submission extends Model
{
    use HasUuids, SoftDeletes;

    protected $fillable = ['name', 'email', 'subject', 'message', 'category_id', 'is_resolved'];

    protected $attributes = ['is_resolved' => false];

    protected function casts(): array
    {
        return [
            'is_resolved' => 'boolean',
            'created_at' => 'immutable_datetime',
            'updated_at' => 'immutable_datetime',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class)->orderBy('name');
    }

    public function notes(): MorphMany
    {
        return $this->morphMany(Note::class, 'notable')->orderBy('id');
    }

    #[Scope]
    protected function withStatus(Builder $query, ?string $status): void
    {
        if ($status !== null) {
            $query->where('is_resolved', $status === 'resolved');
        }
    }

    #[Scope]
    protected function inCategory(Builder $query, ?string $categoryId): void
    {
        if ($categoryId !== null) {
            $query->where('category_id', $categoryId);
        }
    }

    #[Scope]
    protected function newestFirst(Builder $query): void
    {
        $query->latest()->orderByDesc('id');
    }
}
