@extends('layouts.app')

@section('title', 'Обратная связь — '.config('app.name'))

@section('content')
    <section class="content-card narrow-card">
        <div class="section-heading">
            <h1>Напишите нам</h1>
            <p>Заполните все поля формы.</p>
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

        <form method="POST" action="{{ route('feedback.store') }}" novalidate>
            @csrf

            <div class="form-grid">
                <div class="form-field">
                    <label for="name">Имя</label>
                    <input id="name" name="name" type="text" value="{{ old('name') }}" maxlength="100" autocomplete="name" required>
                </div>

                <div class="form-field">
                    <label for="email">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" maxlength="255" autocomplete="email" required>
                </div>

                <div class="form-field form-field-full">
                    <label for="subject">Тема</label>
                    <input id="subject" name="subject" type="text" value="{{ old('subject') }}" maxlength="150" required>
                </div>

                <div class="form-field form-field-full">
                    <label for="message">Сообщение</label>
                    <textarea id="message" name="message" rows="7" minlength="10" maxlength="2000" required>{{ old('message') }}</textarea>
                    <span class="field-hint">От 10 до 2000 символов</span>
                </div>
            </div>

            <button class="button" type="submit">Отправить сообщение</button>
        </form>
    </section>
@endsection
