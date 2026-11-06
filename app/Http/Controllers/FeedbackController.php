<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use JsonException;
use RuntimeException;

class FeedbackController extends Controller
{
    public function index(): View
    {
        $submissions = collect(Storage::disk('local')->files('feedback'))
            ->map(function (string $path): ?array {
                try {
                    $submission = json_decode(
                        Storage::disk('local')->get($path),
                        true,
                        flags: JSON_THROW_ON_ERROR,
                    );
                } catch (JsonException) {
                    return null;
                }

                return is_array($submission) ? $submission : null;
            })
            ->filter()
            ->sortByDesc('created_at')
            ->values();

        return view('feedback.index', compact('submissions'));
    }

    public function create(): View
    {
        return view('feedback.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255'],
            'subject' => ['required', 'string', 'max:150'],
            'message' => ['required', 'string', 'min:10', 'max:2000'],
        ], [
            'name.required' => 'Укажите ваше имя.',
            'name.max' => 'Имя не должно быть длиннее 100 символов.',
            'email.required' => 'Укажите адрес электронной почты.',
            'email.email' => 'Введите корректный адрес электронной почты.',
            'email.max' => 'Email не должен быть длиннее 255 символов.',
            'subject.required' => 'Укажите тему сообщения.',
            'subject.max' => 'Тема не должна быть длиннее 150 символов.',
            'message.required' => 'Введите сообщение.',
            'message.min' => 'Сообщение должно содержать не менее 10 символов.',
            'message.max' => 'Сообщение не должно быть длиннее 2000 символов.',
        ]);

        $submission = [
            'id' => (string) Str::uuid(),
            ...$validated,
            'created_at' => now()->toIso8601String(),
        ];

        $stored = Storage::disk('local')->put(
            "feedback/{$submission['id']}.json",
            json_encode(
                $submission,
                JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR,
            ),
        );

        if (! $stored) {
            throw new RuntimeException('Не удалось сохранить обращение.');
        }

        return to_route('feedback.create')
            ->with('success', 'Спасибо! Ваше сообщение успешно сохранено.');
    }
}
