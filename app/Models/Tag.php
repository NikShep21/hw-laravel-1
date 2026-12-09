<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Tag extends Model
{
    protected $fillable = ['name'];

    protected function casts(): array
    {
        return ['is_archived' => 'boolean'];
    }

    public function submissions(): BelongsToMany
    {
        return $this->belongsToMany(Submission::class);
    }
}
