@extends('layouts.app')

@section('title', 'Модерация комментариев')

@section('content')
    <h1>Модерация комментариев</h1>

    @if (session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    @forelse ($comments as $comment)
        <div class="comment">
            <div class="article-meta">
                {{ $comment->user->name }} · {{ $comment->created_at->format('d.m.Y H:i') }} ·
                <a href="{{ route('articles.show', $comment->article) }}">{{ $comment->article->title }}</a>
            </div>
            <p>{{ $comment->text }}</p>

            <div class="news-card-actions">
                <form action="{{ route('comments.approve', $comment) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="edit-link">Принять</button>
                </form>
                <form action="{{ route('comments.reject', $comment) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="delete-btn">Отклонить</button>
                </form>
            </div>
        </div>
    @empty
        <p>Новых комментариев нет.</p>
    @endforelse
@endsection
