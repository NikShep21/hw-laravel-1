<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FeedbackTest extends TestCase
{
    public function test_feedback_form_is_available(): void
    {
        $this->get(route('feedback.create'))
            ->assertOk()
            ->assertSee('Напишите нам')
            ->assertSee('name="message"', false);
    }

    public function test_valid_feedback_is_saved_to_a_unique_json_file(): void
    {
        Storage::fake('local');

        $response = $this->post(route('feedback.store'), [
            'name' => 'Анна Иванова',
            'email' => 'anna@example.com',
            'subject' => 'Вопрос по приложению',
            'message' => 'Это тестовое сообщение для проверки сохранения.',
        ]);

        $response
            ->assertRedirect(route('feedback.create'))
            ->assertSessionHasNoErrors()
            ->assertSessionHas('success');

        $files = Storage::disk('local')->files('feedback');

        $this->assertCount(1, $files);
        $this->assertMatchesRegularExpression('/^feedback\/[0-9a-f-]{36}\.json$/', $files[0]);

        $submission = json_decode(Storage::disk('local')->get($files[0]), true, flags: JSON_THROW_ON_ERROR);

        $this->assertSame('Анна Иванова', $submission['name']);
        $this->assertSame('anna@example.com', $submission['email']);
        $this->assertArrayHasKey('created_at', $submission);
    }

    public function test_invalid_feedback_is_rejected(): void
    {
        Storage::fake('local');

        $this->from(route('feedback.create'))
            ->post(route('feedback.store'), [
                'name' => '',
                'email' => 'not-an-email',
                'subject' => '',
                'message' => 'Коротко',
            ])
            ->assertRedirect(route('feedback.create'))
            ->assertSessionHasErrors(['name', 'email', 'subject', 'message']);

        $this->assertSame([], Storage::disk('local')->files('feedback'));
    }

    public function test_submissions_are_rendered_in_the_table(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('feedback/example.json', json_encode([
            'id' => 'example',
            'name' => 'Иван Петров',
            'email' => 'ivan@example.com',
            'subject' => 'Тестовая тема',
            'message' => 'Содержимое тестового обращения.',
            'created_at' => '2026-11-06T10:00:00+08:00',
        ], JSON_THROW_ON_ERROR));

        $this->get(route('submissions.index'))
            ->assertOk()
            ->assertSee('Иван Петров')
            ->assertSee('Тестовая тема')
            ->assertSee('Содержимое тестового обращения.');
    }
}
