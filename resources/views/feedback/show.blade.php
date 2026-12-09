@extends('layouts.app')

@section('title', $submission->subject.' — '.config('app.name'))

@section('content')
    <article class="content-card narrow-card">
        <h1>{{ $submission->subject }}</h1>
        @if (session('success'))
            <div class="alert alert-success" role="status">{{ session('success') }}</div>
        @endif

        <p>{{ $submission->name }} · <a href="mailto:{{ $submission->email }}">{{ $submission->email }}</a> · {{ $submission->created_at->format('d.m.Y H:i') }}</p>
        <p><strong>Статус</strong> {{ $submission->is_resolved ? 'Решено' : 'Открыто' }}</p>
        @if ($submission->category)
            <p><strong>Категория</strong> <a href="{{ route('submissions.index', ['category_id' => $submission->category_id]) }}">{{ $submission->category->name }}</a></p>
        @endif
        @if ($sections->isNotEmpty())
            <p><strong>Разделы сайта</strong> {{ $sections->pluck('name')->implode(', ') }}</p>
        @endif
        @if ($archivedTags->isNotEmpty())
            <p><strong>Прежние метки</strong> {{ $archivedTags->pluck('name')->implode(', ') }}</p>
        @endif
        <p class="note">{{ $submission->message }}</p>

        <div class="actions">
            <a class="button button-secondary" href="{{ route('submissions.index') }}">К списку</a>
            <a class="button" href="{{ route('submissions.edit', $submission) }}">Редактировать</a>
            <form method="POST" action="{{ route('submissions.destroy', $submission) }}">
                @csrf
                @method('DELETE')
                <button class="button button-danger" type="submit">Удалить</button>
            </form>
        </div>

        <section class="notes">
            <h2>Заметки</h2>
            @forelse ($submission->notes as $note)
                <p class="note">{{ $note->body }}</p>
            @empty
                <p>Заметок пока нет.</p>
            @endforelse

            <form method="POST" action="{{ route('submissions.notes.store', $submission) }}">
                @csrf
                <div class="form-field">
                    <label for="body">Новая заметка</label>
                    <textarea id="body" name="body" rows="3" maxlength="1000" required>{{ is_string(old('body')) ? old('body') : '' }}</textarea>
                    @error('body')
                        <div class="alert alert-error" role="alert">{{ $message }}</div>
                    @enderror
                </div>
                <div class="actions">
                    <button class="button button-secondary" type="submit">Добавить заметку</button>
                </div>
            </form>
        </section>
    </article>
@endsection
