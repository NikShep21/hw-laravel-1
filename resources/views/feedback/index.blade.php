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

        @if ($submissions->isEmpty())
            <div class="empty-state">
                <h2>Обращений пока нет</h2>
                <p>Заполните форму, и первая запись появится в этой таблице.</p>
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
                            <th>Сообщение</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($submissions as $submission)
                            <tr>
                                <td>{{ \Illuminate\Support\Carbon::parse($submission['created_at'])->timezone(config('app.timezone'))->format('d.m.Y H:i') }}</td>
                                <td>{{ $submission['name'] }}</td>
                                <td><a href="mailto:{{ $submission['email'] }}">{{ $submission['email'] }}</a></td>
                                <td>{{ $submission['subject'] }}</td>
                                <td class="message-cell">{{ $submission['message'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection
