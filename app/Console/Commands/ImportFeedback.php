<?php

namespace App\Console\Commands;

use App\Http\Requests\SubmissionRequest;
use App\Models\Submission;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use JsonException;

class ImportFeedback extends Command
{
    protected $signature = 'feedback:import';

    protected $description = 'Перенести обращения v1.0 из JSON-файлов в базу данных';

    public function handle(): int
    {
        $disk = Storage::disk('local');
        $imported = 0;
        $existing = 0;
        $invalid = 0;

        foreach ($disk->files('feedback') as $path) {
            if (pathinfo($path, PATHINFO_EXTENSION) !== 'json') {
                continue;
            }

            try {
                $data = json_decode($disk->get($path) ?? '', true, flags: JSON_THROW_ON_ERROR);
            } catch (JsonException) {
                $data = null;
            }

            $validator = Validator::make(is_array($data) ? $data : [], SubmissionRequest::contentRules() + [
                'id' => ['required', 'uuid'],
                'created_at' => ['required', 'date_format:Y-m-d\\TH:i:sP'],
            ]);

            if ($validator->fails()) {
                $this->warn('Пропущен некорректный файл: '.basename($path));
                $invalid++;

                continue;
            }

            $attributes = $validator->validated();
            $id = strtolower($attributes['id']);
            $createdAt = Carbon::parse($attributes['created_at'])->timezone(config('app.timezone'));
            unset($attributes['id']);

            $record = Submission::unguarded(fn () => Submission::withTrashed()->firstOrCreate(
                ['id' => $id],
                [...$attributes, 'created_at' => $createdAt, 'updated_at' => $createdAt],
            ));

            if ($record->wasRecentlyCreated) {
                $imported++;
            } else {
                $existing++;
            }
        }

        $this->info("Импортировано: {$imported}. Уже в базе: {$existing}. Некорректных файлов: {$invalid}.");

        return $invalid === 0 ? self::SUCCESS : self::FAILURE;
    }
}
