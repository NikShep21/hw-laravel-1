@extends('layouts.app')

@section('title', 'Обращения — '.config('app.name'))

@section('content')
    <section class="content-card">
        <div class="section-heading heading-row">
            <div>
                <h1>Все обращения</h1>
            </div>
            <a class="button" href="{{ route('feedback.create') }}">Новое обращение</a>
        </div>

        @if (session('success'))
            <div class="alert alert-success" role="status">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-error" role="alert">Проверьте параметры фильтра.</div>
        @endif

        <form method="GET" action="{{ route('submissions.index') }}" class="filters">
            <label for="status">Статус</label>
            <select class="feedback-select" id="status" name="status">
                <option value="">Все</option>
                <option value="open" @selected(($filters['status'] ?? null) === 'open')>Открыто</option>
                <option value="resolved" @selected(($filters['status'] ?? null) === 'resolved')>Решено</option>
            </select>
            <label for="category_id">Категория</label>
            <select class="feedback-select" id="category_id" name="category_id">
                <option value="">Все</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(($filters['category_id'] ?? null) === $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
            <button class="button button-secondary" type="submit">Применить</button>
        </form>

        @if ($selectedCategory)
            <p><strong>{{ $selectedCategory->name }}</strong> · активных записей в категории: {{ $selectedCategory->submissions_count }}</p>
            @foreach ($selectedCategory->notes as $note)
                <p>{{ $note->body }}</p>
            @endforeach
        @endif

        @if ($submissions->isEmpty())
            <div class="empty-state">
                <h2>Обращений пока нет</h2>
                <p>На этой странице нет обращений с выбранными параметрами.</p>
            </div>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Дата</th>
                            <th>Имя</th>
                            <th>Email</th>
                            <th>Тема</th>
                            <th>Категория и метки</th>
                            <th>Статус</th>
                            <th>Сообщение</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($submissions as $submission)
                            <tr>
                                <td>{{ $submission->created_at->format('d.m.Y H:i') }}</td>
                                <td>{{ $submission->name }}</td>
                                <td><a href="mailto:{{ $submission->email }}">{{ $submission->email }}</a></td>
                                <td><a href="{{ route('submissions.show', $submission) }}">{{ $submission->subject }}</a></td>
                                <td>
                                    @if ($submission->category)
                                        <a href="{{ route('submissions.index', ['category_id' => $submission->category_id]) }}">{{ $submission->category->name }}</a>
                                    @endif
                                    @if ($submission->tags->isNotEmpty())
                                        <div>{{ $submission->tags->pluck('name')->implode(', ') }}</div>
                                    @endif
                                </td>
                                <td>{{ $submission->is_resolved ? 'Решено' : 'Открыто' }}</td>
                                <td class="message-cell">{{ $submission->message }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
        {{ $submissions->links('feedback.pagination') }}
    </section>
@endsection
