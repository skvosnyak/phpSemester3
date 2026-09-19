<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
  public function create()
  {
    return view('auth.signin');
  }

  public function registration(Request $request)
  {
    $validated = $request->validate([
      'name' => 'required|string|max:255',
      'email' => 'required|email',
      'password' => 'required|string|min:6',
    ]);
    $path = storage_path('app/users.json');
    $users = json_decode(file_get_contents($path), true) ?? [];

    $validated['password'] = bcrypt($validated['password']);
    $users[] = $validated;

    file_put_contents($path, json_encode($users, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

    return redirect()->route('home');
  }
}
