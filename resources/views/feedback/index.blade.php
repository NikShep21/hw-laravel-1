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
            <select class="feedback-select" id="status" name="status" onchange="this.form.requestSubmit()">
                <option value="">Все</option>
                <option value="open" @selected(($filters['status'] ?? null) === 'open')>Открыто</option>
                <option value="resolved" @selected(($filters['status'] ?? null) === 'resolved')>Решено</option>
            </select>
            @if ($selectedCategory)
                <input type="hidden" name="category_id" value="{{ $selectedCategory->id }}">
                <a href="{{ route('submissions.index', ['status' => $filters['status'] ?? null]) }}">Все категории</a>
            @endif
            <noscript><button class="button button-secondary" type="submit">Применить</button></noscript>
        </form>

        @if ($selectedCategory)
            <p><strong>{{ $selectedCategory->name }}</strong> · активных записей в категории: {{ $selectedCategory->submissions_count }}</p>
            @foreach ($selectedCategory->notes as $note)
                <p>{{ $note->body }}</p>
            @endforeach
        @endif

        @if ($submissions->isEmpty())
            <div class="empty-state">
                <h2>{{ (($filters['status'] ?? null) || $selectedCategory) ? 'Обращения не найдены' : 'Обращений пока нет' }}</h2>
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
                            <th>Категория</th>
                            <th>Статус</th>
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
                                        <a href="{{ route('submissions.index', ['category_id' => $submission->category_id, 'status' => $filters['status'] ?? null]) }}">{{ $submission->category->name }}</a>
                                    @endif
                                </td>
                                <td>{{ $submission->is_resolved ? 'Решено' : 'Открыто' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
        {{ $submissions->links('feedback.pagination') }}
    </section>
@endsection
