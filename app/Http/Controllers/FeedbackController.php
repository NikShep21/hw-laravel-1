<?php

namespace App\Http\Controllers;

use App\Actions\SaveSubmission;
use App\Http\Requests\SubmissionFilterRequest;
use App\Http\Requests\SubmissionRequest;
use App\Models\Category;
use App\Models\Submission;
use App\Models\Tag;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class FeedbackController extends Controller
{
    public function index(SubmissionFilterRequest $request): View
    {
        $status = $request->validated('status');

        $submissions = Submission::query()
            ->with('category')
            ->withStatus($status)
            ->newestFirst()
            ->paginate(15)
            ->appends('status', $status);

        return view('feedback.index', [
            'submissions' => $submissions,
            'status' => $status,
        ]);
    }

    public function create(): View
    {
        return $this->form(new Submission);
    }

    public function store(SubmissionRequest $request, SaveSubmission $save): RedirectResponse
    {
        $save->handle(new Submission, $request->validated());

        return to_route('feedback.create')
            ->with('success', 'Спасибо! Ваше сообщение успешно сохранено.');
    }

    public function show(Submission $submission): View
    {
        $submission->load(['category', 'tags']);
        $sections = $submission->tags->where('is_archived', false);

        return view('feedback.show', compact('submission', 'sections'));
    }

    public function edit(Submission $submission): View
    {
        return $this->form($submission->load('tags'));
    }

    public function update(SubmissionRequest $request, Submission $submission, SaveSubmission $save): RedirectResponse
    {
        $save->handle($submission, $request->validated() + ['tag_ids' => []], preserveArchivedTags: true);

        return to_route('submissions.show', $submission)->with('success', 'Обращение обновлено.');
    }

    public function destroy(Submission $submission): RedirectResponse
    {
        $submission->delete();

        return to_route('submissions.index')->with('success', 'Обращение удалено.');
    }

    private function form(Submission $submission): View
    {
        return view('feedback.create', [
            'submission' => $submission,
            'categories' => Category::orderBy('name')->get(),
            'sections' => Tag::where('is_archived', false)->orderBy('name')->get(),
        ]);
    }
}
