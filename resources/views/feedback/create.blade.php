@extends('layouts.app')

@section('title', ($submission->exists ? 'Редактирование' : 'Обратная связь').' — '.config('app.name'))

@section('content')
    @php
        $textInput = collect(session()->getOldInput())->filter(fn ($value) => is_string($value) || $value === null);
    @endphp

    <section class="content-card narrow-card">
        <div class="section-heading">
            <h1>{{ $submission->exists ? 'Редактировать обращение' : 'Напишите нам' }}</h1>
        </div>

        @if (session('success'))
            <div class="alert alert-success" role="status">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-error" role="alert">
                <strong>Проверьте заполнение формы:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ $submission->exists ? route('submissions.update', $submission) : route('feedback.store') }}" novalidate>
            @csrf
            @if ($submission->exists)
                @method('PUT')
            @endif

            <div class="form-grid">
                <div class="form-field">
                    <label for="name">Имя</label>
                    <input id="name" name="name" type="text" value="{{ $textInput->get('name', $submission->name) }}" maxlength="100" autocomplete="name" required>
                </div>

                <div class="form-field">
                    <label for="email">Email</label>
                    <input id="email" name="email" type="email" value="{{ $textInput->get('email', $submission->email) }}" maxlength="255" autocomplete="email" required>
                </div>

                <div class="form-field form-field-full">
                    <label for="subject">Тема</label>
                    <input id="subject" name="subject" type="text" value="{{ $textInput->get('subject', $submission->subject) }}" maxlength="150" required>
                </div>

                <div class="form-field form-field-full">
                    <label for="message">Сообщение</label>
                    <textarea id="message" name="message" rows="7" minlength="10" maxlength="2000" required>{{ $textInput->get('message', $submission->message) }}</textarea>
                    <span class="field-hint">От 10 до 2000 символов</span>
                </div>
                <div class="form-field">
                    <label for="category_id">Категория</label>
                    <select class="feedback-select" id="category_id" name="category_id">
                        <option value="">Без категории</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected($textInput->get('category_id', $submission->category_id) === $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                @if ($submission->exists)
                    <div class="form-field">
                        <label for="is_resolved">Статус</label>
                        <select class="feedback-select" id="is_resolved" name="is_resolved">
                            <option value="0" @selected(! $textInput->get('is_resolved', $submission->is_resolved))>Открыто</option>
                            <option value="1" @selected($textInput->get('is_resolved', $submission->is_resolved))>Решено</option>
                        </select>
                    </div>
                @endif
                @if ($sections->isNotEmpty())
                    @php
                        $selectedTags = (array) old('tag_ids', $submission->exists && !session()->hasOldInput() ? $submission->tags->modelKeys() : []);
                    @endphp
                    <fieldset class="form-field-full tag-fieldset">
                        <legend>Разделы сайта <span class="field-hint">(необязательно)</span></legend>
                        <div class="tag-options">
                            @foreach ($sections as $section)
                                <label class="tag-option">
                                    <input name="tag_ids[]" type="checkbox" value="{{ $section->id }}" @checked(in_array($section->id, $selectedTags))>
                                    {{ $section->name }}
                                </label>
                            @endforeach
                        </div>
                    </fieldset>
                @endif
            </div>

            <button class="button" type="submit">{{ $submission->exists ? 'Сохранить изменения' : 'Отправить сообщение' }}</button>
            @if ($submission->exists)
                <a class="button button-secondary" href="{{ route('submissions.show', $submission) }}">Отмена</a>
                <button class="button button-danger" type="submit" form="delete-submission">Удалить</button>
            @endif
        </form>

        @if ($submission->exists)
            <form id="delete-submission" method="POST" action="{{ route('submissions.destroy', $submission) }}">
                @csrf
                @method('DELETE')
            </form>
        @endif
    </section>
@endsection
