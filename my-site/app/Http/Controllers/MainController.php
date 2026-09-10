<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MainController extends Controller
{
    public function index()
    {
        $json = file_get_contents(public_path('data/items.json'));
        $items = json_decode($json, true);

        return view('pages.home', ['items' => $items]);
    }

    public function gallery($id)
    {
        $json = file_get_contents(public_path('data/items.json'));
        $items = json_decode($json, true);

        $item = collect($items)->firstWhere('id', (int) $id);

        if (!$item) {
            abort(404);
        }

        return view('pages.gallery', ['item' => $item]);
    }

    public function about()
    {
        return view('pages.about');
    }

    public function contacts()
    {
        $contacts = [
            'phone' => '+7(676)767-67-67',
            'email' => 'example@example.com',
            'address' => 'г. Москва, ул. Примерная, д. 1',
            'work_hours' => 'Пн-Пт: 9:00–18:00',
        ];

        return view('pages.contacts', ['contacts' => $contacts]);
    }
}