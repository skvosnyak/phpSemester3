@extends('layouts.app')

@section('title', 'Войти')

@section('content')
  <h1>Войти</h1>
  <form method="POST" action="{{ route('registration') }}">
    @csrf
    <label for="nameInput">
      <span>Name:</span>
      <input name="name" id="nameInput" type="text" required>
    </label>

    <label for="emailInput">
      <span>Email:</span>
      <input name="email" id="emailInput" type="email" required>
    </label>

    <label for="passwordInput">
      <span>Password:</span>
      <input name="password" id="passwordInput" type="password" required>
    </label>

    <button type="submit">Войти</button>
  </form>
@endsection