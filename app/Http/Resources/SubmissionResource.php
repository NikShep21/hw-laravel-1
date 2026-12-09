<?php

namespace App\Http\Resources;

use App\Models\Note;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SubmissionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'subject' => $this->subject,
            'message' => $this->message,
            'is_resolved' => $this->is_resolved,
            'created_at' => $this->created_at->toIso8601String(),
            'updated_at' => $this->updated_at->toIso8601String(),
            'category' => $this->whenLoaded('category', fn ($category) => $category->only(['id', 'name'])),
            'tags' => $this->whenLoaded('tags', fn ($tags) => $tags->map(fn (Tag $tag) => $tag->only(['id', 'name']))),
            'notes' => $this->whenLoaded('notes', fn ($notes) => $notes->map(fn (Note $note) => [
                'id' => $note->id,
                'body' => $note->body,
                'created_at' => $note->created_at->toIso8601String(),
            ])),
        ];
    }
}
