@extends('layouts.app')

@section('title', 'Главная — '.config('app.name'))

@section('content')
    <section class="content-card">
        <h1>Обратная связь</h1>
        <p>Здесь можно оставить сообщение и посмотреть полученные обращения.</p>

        <div class="actions">
            <a class="button" href="{{ route('feedback.create') }}">Написать нам</a>
            <a class="button button-secondary" href="{{ route('submissions.index') }}">Посмотреть обращения</a>
        </div>
    </section>
@endsection
