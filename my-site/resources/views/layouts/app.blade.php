<!DOCTYPE html>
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
      <a href="{{ route('signin') }}">Регистрация</a>
      <a href="{{ route('articles') }}">Новости</a>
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
