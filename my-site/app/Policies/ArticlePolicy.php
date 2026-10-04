<?php

namespace App\Policies;

use App\Models\Article;
use App\Models\User;
use Illuminate\Auth\Access\Response;

/**
 * Модератору всё разрешено заранее через Gate::before в AuthServiceProvider,
 * поэтому методы ниже срабатывают только для остальных пользователей.
 */
class ArticlePolicy
{
    public function viewAny(?User $user): bool
    {
        return true;
    }

    public function view(?User $user, Article $article): bool
    {
        return true;
    }

    public function create(User $user): Response
    {
        return Response::deny('Создавать новости может только модератор.');
    }

    public function update(User $user, Article $article): Response
    {
        return Response::deny('Редактировать новости может только модератор.');
    }

    public function delete(User $user, Article $article): Response
    {
        return Response::deny('Удалять новости может только модератор.');
    }
}
