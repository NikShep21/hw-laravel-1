@extends('layouts.app')

@section('title', $submission->subject.' — '.config('app.name'))

@section('content')
    <article class="content-card narrow-card">
        <a class="submission-back" href="{{ route('submissions.index') }}">
            <span aria-hidden="true">←</span> Все обращения
        </a>
        <h1>{{ $submission->subject }}</h1>
        @if (session('success'))
            <div class="alert alert-success" role="status">{{ session('success') }}</div>
        @endif

        <p>{{ $submission->name }} · {{ $submission->email }} · {{ $submission->created_at->format('d.m.Y H:i') }}</p>
        <p><strong>Статус</strong> {{ $submission->is_resolved ? 'Решено' : 'Открыто' }}</p>
        @if ($submission->category)
            <p><strong>Категория</strong> {{ $submission->category->name }}</p>
        @endif
        @if ($sections->isNotEmpty())
            <p><strong>Разделы сайта</strong> {{ $sections->pluck('name')->implode(', ') }}</p>
        @endif
        <section class="submission-message">
            <h2>Сообщение</h2>
            <p>{{ $submission->message }}</p>
        </section>
    </article>
@endsection
