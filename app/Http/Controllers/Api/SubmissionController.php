<?php

namespace App\Http\Controllers\Api;

use App\Actions\SaveSubmission;
use App\Http\Controllers\Controller;
use App\Http\Requests\SubmissionFilterRequest;
use App\Http\Requests\SubmissionRequest;
use App\Http\Resources\SubmissionResource;
use App\Models\Submission;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class SubmissionController extends Controller
{
    public function index(SubmissionFilterRequest $request): AnonymousResourceCollection
    {
        $filters = $request->safe()->only(['status', 'category_id']);

        return SubmissionResource::collection(
            Submission::query()
                ->with(['category', 'tags'])
                ->withStatus($filters['status'] ?? null)
                ->inCategory($filters['category_id'] ?? null)
                ->newestFirst()
                ->paginate(15)
                ->appends($filters),
        );
    }

    public function store(SubmissionRequest $request, SaveSubmission $save): SubmissionResource
    {
        return $this->show($save->handle(new Submission, $request->validated()));
    }

    public function show(Submission $submission): SubmissionResource
    {
        return new SubmissionResource($submission->load(['category', 'tags', 'notes']));
    }

    public function update(SubmissionRequest $request, Submission $submission, SaveSubmission $save): SubmissionResource
    {
        return $this->show($save->handle($submission, $request->validated()));
    }

    public function destroy(Submission $submission): Response
    {
        $submission->delete();

        return response()->noContent();
    }
}
