@extends('layouts.app')

@section('title', 'Регистрация')

@section('content')
<h1>Регистрация</h1>

@if ($errors->any())
    <ul class="alert-error">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

<form method="POST" action="{{ route('register.store') }}" class="news-form">
    @csrf

    <label for="nameInput">
        <span>Имя:</span>
        <input id="nameInput" name="name" type="text" value="{{ old('name') }}" required>
    </label>

    <label for="emailInput">
        <span>Email:</span>
        <input id="emailInput" name="email" type="email" value="{{ old('email') }}" required>
    </label>

    <label for="passwordInput">
        <span>Пароль:</span>
        <input id="passwordInput" name="password" type="password" required>
    </label>

    <label for="passwordConfirmInput">
        <span>Подтвердите пароль:</span>
        <input id="passwordConfirmInput" name="password_confirmation" type="password" required>
    </label>

    <button type="submit" class="btn">Зарегистрироваться</button>
</form>

<p>Уже есть аккаунт? <a href="{{ route('login') }}">Войти</a></p>
@endsection
