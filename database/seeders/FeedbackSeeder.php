<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Tag;
use Illuminate\Database\Seeder;

class FeedbackSeeder extends Seeder
{
    public function run(): void
    {
        $support = Category::firstOrCreate(['name' => 'Техническая поддержка']);
        $support->notes()->firstOrCreate([
            'body' => 'При сообщении об ошибке укажите страницу и шаги, на которых она возникает.',
        ]);

        Category::firstOrCreate(['name' => 'Предложения']);
        Category::firstOrCreate(['name' => 'Другие вопросы']);

        Tag::firstOrCreate(['name' => 'Ошибка']);
        Tag::firstOrCreate(['name' => 'Улучшение']);
        Tag::firstOrCreate(['name' => 'Нужен ответ']);
    }
}
