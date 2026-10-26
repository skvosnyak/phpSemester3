<!DOCTYPE html>
<html lang="ru">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'Мой сайт')</title>
  <link rel="stylesheet" href="{{ asset('css/app.css') }}">
  @vite(['resources/js/app.js'])
</head>

<body>

<div id="app"></div>

<header>
    <div class="container header-inner">
        <a href="{{ route('home') }}" class="brand">Мой сайт</a>

        <nav class="main-nav">
            <a href="{{ route('home') }}" @class(['active' => request()->routeIs('home', 'gallery')])>Главная</a>
            <a href="{{ route('about') }}" @class(['active' => request()->routeIs('about')])>О нас</a>
            <a href="{{ route('contacts') }}" @class(['active' => request()->routeIs('contacts')])>Контакты</a>
            <a href="{{ route('articles.index') }}" @class(['active' => request()->routeIs('articles.index', 'articles.show')])>Новости</a>
            @can('create', App\Models\Article::class)
                <a href="{{ route('articles.create') }}" @class(['nav-accent', 'active' => request()->routeIs('articles.create')])>Создать новость</a>
            @endcan
            @can('moderate-comments')
                <a href="{{ route('comments.moderation') }}" @class(['active' => request()->routeIs('comments.moderation')])>Модерация</a>
            @endcan
        </nav>

        <div class="user-area">
            @auth
                @php($unread = Auth::user()->unreadNotifications)
                <details class="notifications">
                    <summary>
                        Уведомления
                        @if ($unread->isNotEmpty())
                            <span class="notifications-count">{{ $unread->count() }}</span>
                        @endif
                    </summary>
                    <div class="notifications-menu">
                        @forelse ($unread as $notification)
                            <a href="{{ route('notifications.read', $notification->id) }}" class="notifications-item">
                                <span class="notifications-title">{{ $notification->data['article_title'] ?? 'Новая статья' }}</span>
                                <span class="notifications-time">Новая статья · {{ $notification->created_at->format('d.m.Y H:i') }}</span>
                            </a>
                        @empty
                            <p class="notifications-empty">Нет новых уведомлений</p>
                        @endforelse
                    </div>
                </details>
                <span>
                    {{ Auth::user()->name }}
                    @if (Auth::user()->role)
                        <span class="user-role">{{ Auth::user()->role->title }}</span>
                    @endif
                </span>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit">Выйти</button>
                </form>
            @else
                <a href="{{ route('login') }}">Войти</a>
                <a href="{{ route('register') }}">Регистрация</a>
            @endauth
        </div>
    </div>
</header>

  <main>
    @yield('content')
  </main>

  <footer>
    <p>Зарубин Дмитрий Николаевич, группа 251-321</p>
  </footer>

</body>

</html>
