@extends('layouts.app')

@section('title', $article->title)

@section('content')
    <a href="{{ route('articles.index') }}" class="article-back">&larr; Назад к списку</a>

    <h1>{{ $article->title }}</h1>
    <div class="article-meta">{{ $article->created_at->format('d.m.Y H:i') }}</div>

    <p class="article-text">{{ $article->description }}</p>
@endsection
