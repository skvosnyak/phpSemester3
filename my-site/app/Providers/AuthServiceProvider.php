<?php

namespace App\Providers;

use App\Models\Article;
use App\Models\Comment;
use App\Models\User;
use App\Policies\ArticlePolicy;
use Illuminate\Auth\Access\Response;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Gate::policy(Article::class, ArticlePolicy::class);

        // Проверяется раньше всех шлюзов и политик: модератору разрешено всё.
        // null — решение передаётся дальше, в шлюз или политику.
        Gate::before(function (User $user) {
            return $user->isModerator() ? true : null;
        });

        Gate::define('add-comment', function (?User $user) {
            return $user
                ? Response::allow()
                : Response::deny('Чтобы оставить комментарий, войдите в аккаунт.');
        });

        // Изменять и удалять комментарий может его автор (модератор — через Gate::before).
        Gate::define('update-comment', function (User $user, Comment $comment) {
            return $user->id === $comment->user_id
                ? Response::allow()
                : Response::deny('Редактировать комментарий может только его автор.');
        });

        Gate::define('delete-comment', function (User $user, Comment $comment) {
            return $user->id === $comment->user_id
                ? Response::allow()
                : Response::deny('Удалить комментарий может только его автор.');
        });

        Gate::define('moderate-comments', fn (User $user) => Response::deny('Модерировать комментарии может только модератор.'));
    }
}
