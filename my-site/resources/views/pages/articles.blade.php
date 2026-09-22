@extends('layouts.app')

@section('title', 'Новости')

@section('content')

    @forelse ($articles as $article)
        <article class="news-item">
            <h2>{{ $article->title }}</h2>
            @endif
            <p>{{ $article->description }}</p>
            <small>{{ $article->created_at->format('d.m.Y H:i') }}</small>
        </article>
    @empty
        <p>Пока новостей нет.</p>
    @endforelse
    <div class="articlesButtons">
        <a href="{{ route('articles.create') }}">Создать статью</a>
    </div>

@endsection
