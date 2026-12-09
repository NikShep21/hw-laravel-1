@extends('layouts.app')

@section('title', $submission->subject.' — '.config('app.name'))

@section('content')
    <article class="content-card narrow-card">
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
        <p class="submission-message">{{ $submission->message }}</p>

        <div class="actions">
            <a class="button button-secondary" href="{{ route('submissions.index') }}">К списку</a>
        </div>
    </article>
@endsection
