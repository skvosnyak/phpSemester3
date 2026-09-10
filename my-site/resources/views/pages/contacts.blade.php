@extends('layouts.app')

@section('title', 'Контакты')

@section('content')
  <h1>Контакты</h1>
  <ul>
    <li>Телефон: {{ $contacts['phone'] }}</li>
    <li>Email: {{ $contacts['email'] }}</li>
    <li>Адрес: {{ $contacts['address'] }}</li>
    <li>Часы работы: {{ $contacts['work_hours'] }}</li>
  </ul>
@endsection