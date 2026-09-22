@extends('layouts.app')

@section('title', 'Новая новость')

@section('content')
  <h1>Добавить новость</h1>

  <form action="{{ route('articles.store') }}" method="POST" class="news-form">
    @csrf

    <label for="titleInput">
      <span>Заголовок:</span>
      <input id="titleInput" name="title" type="text" value="{{ old('title') }}" required>
    </label>

    <label for="descriptionInput">
      <span>Текст новости:</span>
      <textarea id="descriptionInput" name="description" rows="6" required>{{ old('description') }}</textarea>
    </label>

    <button type="submit">Создать</button>
  </form>
@endsection
