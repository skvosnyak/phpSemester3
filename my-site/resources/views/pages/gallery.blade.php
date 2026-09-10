@extends('layouts.app')

@section('title', $item['title'])

@section('content')
  <a href="{{ route('home') }}">&larr; Назад на главную</a>

  <h1>{{ $item['title'] }}</h1>
  <img src="{{ asset($item['full_image']) }}" alt="{{ $item['title'] }}" class="full-image">
  <p>{{ $item['description'] }}</p>
@endsection