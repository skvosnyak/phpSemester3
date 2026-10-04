@extends('layouts.app')

@section('title', 'Доступ запрещён')

@section('content')
    <h1>Доступ запрещён</h1>

    <div class="alert-error">{{ $message ?? 'У вас нет прав на это действие.' }}</div>

    <a href="{{ route('articles.index') }}" class="article-back">&larr; К списку новостей</a>
@endsection
