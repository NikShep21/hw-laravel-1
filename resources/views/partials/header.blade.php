<header class="site-header">
    <div class="header-inner">
        <a class="brand" href="{{ route('home') }}" aria-label="На главную">
            <svg class="brand-mark" viewBox="0 0 40 40" role="img" aria-label="Логотип">
                <path d="M20 3 35 11.5v17L20 37 5 28.5v-17L20 3Z" fill="currentColor"/>
                <path d="m13 13 7 4 7-4v14l-7 4-7-4V13Z" fill="#fff"/>
            </svg>
            <span>{{ config('app.name') }}</span>
        </a>

        <nav class="main-nav" aria-label="Основное меню">
            <a @class(['active' => request()->routeIs('home')]) href="{{ route('home') }}">Главная</a>
            <a @class(['active' => request()->routeIs('feedback.*')]) href="{{ route('feedback.create') }}">Написать нам</a>
            <a @class(['active' => request()->routeIs('submissions.*')]) href="{{ route('submissions.index') }}">Обращения</a>
        </nav>
    </div>
</header>
