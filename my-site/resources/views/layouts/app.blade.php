<html lang="ru">

<head>
  <meta charset="UTF-8">
  <title>@yield('title', 'Мой сайт')</title>
  <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>

<body>

<header>
    <nav>
        <a href="{{ route('home') }}">Главная</a>
        <a href="{{ route('about') }}">О нас</a>
        <a href="{{ route('contacts') }}">Контакты</a>
        <a href="{{ route('articles.index') }}">Новости</a>
        @can('create', App\Models\Article::class)
            <a href="{{ route('articles.create') }}">Создать новость</a>
        @endcan

        @auth
            <span>Привет, {{ Auth::user()->name }}{{ Auth::user()->role ? ' (' . Auth::user()->role->title . ')' : '' }}!</span>
            <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit">Выйти</button>
            </form>
        @else
            <a href="{{ route('login') }}">Войти</a>
            <a href="{{ route('register') }}">Регистрация</a>
        @endauth
    </nav>
</header>

  <main>
    @yield('content')
  </main>

  <footer>
    <p>Зарубин Дмитрий Николаевич, группа 251-321</p>
  </footer>

</body>

</html>

