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
        $status = $request->validated('status');

        return SubmissionResource::collection(
            Submission::query()
                ->with(['category', 'tags'])
                ->withStatus($status)
                ->newestFirst()
                ->paginate(15)
                ->appends('status', $status),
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
