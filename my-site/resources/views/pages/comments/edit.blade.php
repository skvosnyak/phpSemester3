@extends('layouts.app')

@section('title', 'Редактировать комментарий')

@section('content')
  <a href="{{ route('articles.show', $comment->article_id) }}" class="article-back">&larr; Назад к статье</a>

  <h1>Редактировать комментарий</h1>

  <form action="{{ route('comments.update', $comment) }}" method="POST" class="news-form">
    @csrf
    @method('PUT')

    @error('text')
      <div class="alert-error">{{ $message }}</div>
    @enderror

    <label for="commentInput">
      <span>Текст комментария:</span>
      <textarea id="commentInput" name="text" rows="4" required>{{ old('text', $comment->text) }}</textarea>
    </label>

    <button type="submit">Сохранить</button>
  </form>
@endsection
