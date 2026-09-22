@extends('layouts.app')

@section('title', 'Редактировать новость')

@section('content')
  <h1>Редактировать новость</h1>

  <form action="{{ route('articles.update', $article) }}" method="POST" class="news-form">
    @csrf
    @method('PUT')

    <label for="titleInput">
      <span>Заголовок:</span>
      <input id="titleInput" name="title" type="text" value="{{ old('title', $article->title) }}" required>
    </label>

    <label for="descriptionInput">
      <span>Текст новости:</span>
      <textarea id="descriptionInput" name="description" rows="6"
        required>{{ old('description', $article->description) }}</textarea>
    </label>

    <button type="submit">Сохранить</button>
  </form>
@endsection
