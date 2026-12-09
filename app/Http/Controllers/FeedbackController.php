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
use Illuminate\Http\Request;

class FeedbackController extends Controller
{
    public function index(SubmissionFilterRequest $request): View
    {
        $filters = $request->safe()->only(['status', 'category_id']);
        $categoryId = $filters['category_id'] ?? null;

        $submissions = Submission::query()
            ->with('category')
            ->withStatus($filters['status'] ?? null)
            ->inCategory($categoryId)
            ->newestFirst()
            ->paginate(15)
            ->appends($filters);

        return view('feedback.index', [
            'submissions' => $submissions,
            'filters' => $filters,
            'categories' => Category::orderBy('name')->get(),
            'selectedCategory' => $categoryId === null
                ? null
                : Category::with('notes')->withCount('submissions')->find($categoryId),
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
        $submission->load(['category', 'tags', 'notes']);

        [$archivedTags, $sections] = $submission->tags->partition('is_archived');

        return view('feedback.show', compact('submission', 'sections', 'archivedTags'));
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

    public function addNote(Request $request, Submission $submission): RedirectResponse
    {
        $validated = $request->validate([
            'body' => ['required', 'string', 'max:1000'],
        ], [
            'body.required' => 'Введите текст заметки.',
            'body.max' => 'Заметка не должна быть длиннее 1000 символов.',
        ]);

        $submission->notes()->create($validated);

        return to_route('submissions.show', $submission)->with('success', 'Заметка добавлена.');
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
