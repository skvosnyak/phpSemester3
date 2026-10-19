@extends('layouts.app')

@section('title', $article->title)

@section('content')
    <a href="{{ route('articles.index') }}" class="article-back">&larr; Назад к списку</a>

    <h1>{{ $article->title }}</h1>
    <div class="article-meta">{{ $article->created_at->format('d.m.Y H:i') }}</div>

    <p class="article-text">{{ $article->description }}</p>

    <section class="comments">
        <h2>Комментарии ({{ $article->comments->count() }})</h2>

        @if (session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        @forelse ($article->comments as $comment)
            <div class="comment">
                <div class="article-meta">
                    {{ $comment->user->name }} · {{ $comment->created_at->format('d.m.Y H:i') }}
                </div>
                <p>{{ $comment->text }}</p>

                @canany(['update-comment', 'delete-comment'], $comment)
                    <div class="news-card-actions">
                        @can('update-comment', $comment)
                            <a href="{{ route('comments.edit', $comment) }}" class="edit-link">Изменить</a>
                        @endcan
                        @can('delete-comment', $comment)
                            <form action="{{ route('comments.destroy', $comment) }}" method="POST" onsubmit="return confirm('Удалить комментарий?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="delete-btn">Удалить</button>
                            </form>
                        @endcan
                    </div>
                @endcanany
            </div>
        @empty
            <p>Комментариев пока нет.</p>
        @endforelse

        @php($commentAccess = Gate::inspect('add-comment'))
        @if ($commentAccess->allowed())
            <form action="{{ route('comments.store', $article) }}" method="POST" class="news-form">
                @csrf

                @error('text')
                    <div class="alert-error">{{ $message }}</div>
                @enderror

                <label for="commentInput">
                    <span>Ваш комментарий:</span>
                    <textarea id="commentInput" name="text" rows="4" required>{{ old('text') }}</textarea>
                </label>

                <button type="submit">Отправить</button>
            </form>
        @else
            <p>{{ $commentAccess->message() }} <a href="{{ route('login') }}">Войти</a></p>
        @endif
    </section>
@endsection
