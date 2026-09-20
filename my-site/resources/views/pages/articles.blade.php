@extends('layouts.app')

@section('title', 'Новости')

@section('content')

 @forelse ($articles as $article)
        <article class="news-item">
            <h2>{{ $article->title }}</h2>
            @if ($article->preview_image)
                <img src="{{ asset($article->preview_image) }}" alt="{{ $article->title }}">
            @endif
            <p>{{ $article->description }}</p>
            <small>{{ $article->created_at->format('d.m.Y H:i') }}</small>
        </article>
    @empty
        <p>Пока новостей нет.</p>
    @endforelse

@endsection
