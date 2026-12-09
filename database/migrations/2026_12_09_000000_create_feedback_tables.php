<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->string('name')->unique();
            $table->timestamps();
        });

        Schema::create('tags', function (Blueprint $table): void {
            $table->id();
            $table->string('name')->unique();
            $table->timestamps();
        });

        Schema::create('submissions', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('category_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name', 100);
            $table->string('email');
            $table->string('subject', 150);
            $table->text('message');
            $table->boolean('is_resolved')->default(false);
            $table->timestamps();
            $table->softDeletes();
            $table->index(['deleted_at', 'created_at']);
            $table->index(['is_resolved', 'deleted_at', 'created_at']);
        });

        Schema::create('submission_tag', function (Blueprint $table): void {
            $table->foreignUuid('submission_id')->constrained()->cascadeOnDelete();
            $table->foreignId('tag_id')->constrained()->cascadeOnDelete();
            $table->primary(['submission_id', 'tag_id']);
        });

        Schema::create('notes', function (Blueprint $table): void {
            $table->id();
            $table->uuidMorphs('notable');
            $table->text('body');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notes');
        Schema::dropIfExists('submission_tag');
        Schema::dropIfExists('submissions');
        Schema::dropIfExists('tags');
        Schema::dropIfExists('categories');
    }
};
