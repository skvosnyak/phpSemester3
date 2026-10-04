@extends('layouts.app')

@section('title', 'Новости')

@section('content')
    <div class="news-header">
        <h1>Новости</h1>
        @can('create', App\Models\Article::class)
            <a href="{{ route('articles.create') }}" class="btn">+ Добавить новость</a>
        @endcan
    </div>

    @if (session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    <div class="news-grid">
        @forelse ($articles as $article)
            <div class="news-card">
                <div class="news-card-body">
                    <h2><a href="{{ route('articles.show', $article) }}">{{ $article->title }}</a></h2>
                    <p>{{ Str::limit($article->description, 100) }}</p>
                    <div class="news-card-date">{{ $article->created_at->format('d.m.Y H:i') }}</div>
                    <div class="news-card-actions">
                        @can('update', $article)
                            <a href="{{ route('articles.edit', $article) }}" class="edit-link">Редактировать</a>
                        @endcan
                        @can('delete', $article)
                            <form action="{{ route('articles.destroy', $article) }}" method="POST" onsubmit="return confirm('Удалить новость?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="delete-btn">Удалить</button>
                            </form>
                        @endcan
                    </div>
                </div>
            </div>
        @empty
            <p>Пока новостей нет.</p>
        @endforelse
    </div>

    {{ $articles->links() }}
@endsection
