<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Submission;
use App\Models\Tag;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class FeedbackTest extends TestCase
{
    use RefreshDatabase;

    private const PAYLOAD = [
        'name' => 'Анна Иванова',
        'email' => 'anna@example.com',
        'subject' => 'Вопрос по приложению',
        'message' => 'Это тестовое сообщение для проверки сохранения.',
    ];

    public function test_feedback_form_is_available(): void
    {
        $this->get(route('feedback.create'))
            ->assertOk()
            ->assertSee('Напишите нам')
            ->assertSee('Разделы сайта')
            ->assertSee('Главная страница')
            ->assertDontSee('Нужен ответ')
            ->assertSee('name="message"', false);
    }

    public function test_web_feedback_can_be_created_read_updated_and_soft_deleted(): void
    {
        $category = Category::create(['name' => 'Поддержка']);
        $tag = Tag::where('name', 'Форма обратной связи')->sole();
        $this->post(route('feedback.store'), self::PAYLOAD + [
            'category_id' => $category->id,
            'tag_ids' => [$tag->id],
        ])->assertRedirect(route('feedback.create'))
            ->assertSessionHasNoErrors()
            ->assertSessionHas('success');

        $submission = Submission::sole();
        $this->assertTrue($category->submissions()->sole()->is($submission));
        $this->assertTrue($tag->submissions()->sole()->is($submission));
        $archivedTag = Tag::forceCreate(['name' => 'Нужен ответ', 'is_archived' => true]);
        $submission->tags()->attach($archivedTag);

        $this->get(route('submissions.index'))
            ->assertOk()
            ->assertSee(self::PAYLOAD['name'])
            ->assertSee(route('submissions.show', $submission), false)
            ->assertSee(route('submissions.edit', $submission), false)
            ->assertDontSee('href="'.route('submissions.index', ['category_id' => $category->id]).'"', false)
            ->assertDontSee(self::PAYLOAD['message'])
            ->assertDontSee($tag->name);

        $this->get(route('submissions.show', $submission))
            ->assertOk()
            ->assertSee($category->name)
            ->assertSee(self::PAYLOAD['message'])
            ->assertSee($tag->name)
            ->assertDontSee('<form', false)
            ->assertDontSee(route('submissions.edit', $submission), false);

        $this->get(route('submissions.edit', $submission))
            ->assertOk()
            ->assertSee($submission->subject)
            ->assertSee('form="delete-submission"', false)
            ->assertDontSee($archivedTag->name);
        $this->put(route('submissions.update', $submission), [
            ...self::PAYLOAD,
            'subject' => 'Изменённая тема',
            'is_resolved' => '1',
        ])->assertRedirect(route('submissions.show', $submission));

        $this->assertTrue($submission->refresh()->is_resolved);
        $this->assertSame('Изменённая тема', $submission->subject);
        $this->assertTrue($submission->tags->sole()->is($archivedTag));

        $this->get(route('submissions.index', ['status' => 'resolved']))
            ->assertOk()
            ->assertSee($submission->subject);
        $this->get(route('submissions.index', ['status' => 'open']))
            ->assertOk()
            ->assertDontSee($submission->subject);

        $this->delete(route('submissions.destroy', $submission))->assertRedirect(route('submissions.index'));
        $this->assertSoftDeleted($submission);
        $this->get(route('submissions.show', $submission))->assertNotFound();
        $this->get(route('submissions.index'))->assertDontSee($submission->subject);
    }

    public function test_invalid_feedback_is_rejected(): void
    {
        $this->from(route('feedback.create'))
            ->followingRedirects()
            ->post(route('feedback.store'), [
                'name' => '',
                'email' => 'not-an-email',
                'subject' => ['Некорректное значение'],
                'message' => 'Коротко',
            ])
            ->assertOk()
            ->assertSee('Проверьте заполнение формы')
            ->assertSee('Введите корректный адрес электронной почты.');

        $this->assertDatabaseEmpty('submissions');
    }

    public function test_notes_belong_to_both_submissions_and_categories(): void
    {
        $category = Category::create(['name' => 'Поддержка']);
        $categoryNote = $category->notes()->create(['body' => 'Заметка категории']);
        $submission = $category->submissions()->create(self::PAYLOAD);

        $note = $submission->notes()->create(['body' => 'Заметка обращения']);

        $this->assertTrue($note->notable->is($submission));
        $this->assertTrue($categoryNote->notable->is($category));
        $this->getJson(route('api.submissions.show', $submission))
            ->assertOk()
            ->assertJsonPath('data.notes.0.body', $note->body);
        $this->get(route('submissions.show', $submission))
            ->assertOk()
            ->assertDontSee($note->body);
        $this->post("/submissions/{$submission->id}/notes", ['body' => 'Новая заметка'])
            ->assertNotFound();
        $this->get(route('submissions.index', ['category_id' => $category->id]))
            ->assertOk()
            ->assertDontSee($categoryNote->body);
    }

    public function test_api_validates_filters_and_returns_related_resources(): void
    {
        $category = Category::create(['name' => 'Поддержка']);
        $tag = Tag::create(['name' => 'Вопрос']);

        $this->postJson('/api/submissions', self::PAYLOAD + ['tag_ids' => [$tag->id + 1]])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('tag_ids.0');

        $record = $this->postJson('/api/submissions', self::PAYLOAD + [
            'category_id' => $category->id,
            'tag_ids' => [$tag->id],
        ])->assertCreated()
            ->assertJsonPath('data.is_resolved', false)
            ->assertJsonPath('data.category.name', $category->name)
            ->assertJsonPath('data.tags.0.name', $tag->name)
            ->json('data');

        $path = '/api/submissions/'.$record['id'];
        $this->getJson($path)->assertOk()->assertJsonPath('data.notes', []);
        $this->patchJson($path, ['is_resolved' => true])
            ->assertOk()
            ->assertJsonPath('data.is_resolved', true)
            ->assertJsonPath('data.tags.0.id', $tag->id);
        $this->patchJson($path, ['category_id' => null, 'tag_ids' => []])
            ->assertOk()
            ->assertJsonPath('data.category', null)
            ->assertJsonPath('data.tags', []);

        Submission::create([...self::PAYLOAD, 'category_id' => $category->id, 'is_resolved' => true]);
        $this->getJson('/api/submissions?status=open')->assertOk()->assertJsonCount(0, 'data');
        $this->getJson('/api/submissions?status=resolved')
            ->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonFragment(['id' => $category->id, 'name' => $category->name])
            ->assertJsonPath('meta.per_page', 15);
        $this->get('/api/submissions?status=other')->assertUnprocessable()->assertJsonValidationErrors('status');

        $this->deleteJson($path)->assertNoContent();
        $this->getJson($path)->assertNotFound();
        $this->assertSoftDeleted('submissions', ['id' => $record['id']]);
    }

    public function test_import_preserves_legacy_identity_and_does_not_restore_deleted_records(): void
    {
        $disk = Storage::fake('local');
        $id = (string) Str::uuid();
        $path = "feedback/{$id}.json";

        $disk->put($path, json_encode(self::PAYLOAD + [
            'id' => $id,
            'created_at' => '2026-11-06T10:00:00+08:00',
        ], JSON_THROW_ON_ERROR));

        $this->artisan('feedback:import')->assertSuccessful();
        $submission = Submission::sole();
        $this->assertSame($id, $submission->id);
        $this->assertSame('2026-11-06T10:00:00+08:00', $submission->created_at->toIso8601String());

        $submission->update(['subject' => 'Тема после импорта']);
        $submission->delete();
        $disk->put('feedback/bad.json', '{');

        $this->artisan('feedback:import')->assertFailed();
        $this->assertSame('Тема после импорта', Submission::withTrashed()->sole()->subject);
        $this->assertSoftDeleted($submission);
        $disk->assertExists($path);
    }
}
