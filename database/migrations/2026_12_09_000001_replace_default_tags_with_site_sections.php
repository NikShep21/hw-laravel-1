<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tags', function (Blueprint $table): void {
            $table->boolean('is_archived')->default(false);
        });

        DB::table('tags')
            ->whereIn('name', ['Нужен ответ', 'Ошибка', 'Улучшение'])
            ->update(['is_archived' => true]);

        $now = now();
        foreach (['Главная страница', 'Форма обратной связи', 'Список обращений'] as $name) {
            DB::table('tags')->insertOrIgnore(['name' => $name, 'created_at' => $now, 'updated_at' => $now]);
        }
    }

    public function down(): void
    {
        Schema::table('tags', function (Blueprint $table): void {
            $table->dropColumn('is_archived');
        });
    }
};
