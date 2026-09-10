@extends('layouts.app')

@section('title', 'Главная')

@section('content')
  <h1>Добро пожаловать на сайт!</h1>
  <p>Последние новости и материалы:</p>

  <div class="gallery-grid">
    @foreach ($items as $item)
      <div class="gallery-card">
        <a href="{{ route('gallery', $item['id']) }}">
          <img src="{{ asset($item['preview_image']) }}" alt="{{ $item['title'] }}">
        </a>
        <h3>{{ $item['title'] }}</h3>
        <p>{{ $item['description'] }}</p>
      </div>
    @endforeach
  </div>
@endsection