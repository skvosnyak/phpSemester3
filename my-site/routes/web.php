<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('pages.home');
})->name('home');

Route::get('/about', function () {
    return view('pages.about');
})->name('about');

Route::get('/contacts', function () {
    $contacts = [
        'phone' => '+7(676)767-67-67',
        'email' => 'example@example.com',
        'address' => 'г. Москва, ул. Примерная, д. 1',
        'work_hours' => 'Пн-Пт: 9:00–18:00',
    ];

    return view('pages.contacts', ['contacts' => $contacts]);
})->name('contacts');