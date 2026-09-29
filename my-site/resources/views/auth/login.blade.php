@extends('layouts.app')

@section('title', 'Вход')

@section('content')
<h1>Вход</h1>

@if (session('success'))
    <div class="alert-success">{{ session('success') }}</div>
@endif

@if ($errors->any())
    <ul class="alert-error">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

<form method="POST" action="{{ route('login.store') }}" class="news-form">
    @csrf

    <label for="emailInput">
        <span>Email:</span>
        <input id="emailInput" name="email" type="email" value="{{ old('email') }}" required>
    </label>

    <label for="passwordInput">
        <span>Пароль:</span>
        <input id="passwordInput" name="password" type="password" required>
    </label>

    <button type="submit" class="btn">Войти</button>
</form>

<p>Нет аккаунта? <a href="{{ route('register') }}">Зарегистрироваться</a></p>
@endsection
