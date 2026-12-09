<?php

namespace App\Actions;

use App\Models\Submission;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class SaveSubmission
{
    public function handle(Submission $submission, array $data): Submission
    {
        $tagIds = Arr::pull($data, 'tag_ids');

        return DB::transaction(function () use ($submission, $data, $tagIds): Submission {
            if ($submission->exists) {
                $submission = Submission::query()->lockForUpdate()->findOrFail($submission->getKey());
            }

            $submission->fill($data)->save();

            if ($tagIds !== null) {
                $submission->tags()->sync($tagIds);
            }

            return $submission;
        });
    }
}
