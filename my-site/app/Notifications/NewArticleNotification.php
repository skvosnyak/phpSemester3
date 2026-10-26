<?php

namespace App\Notifications;

use App\Models\Article;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

// Уведомление читателям о новой статье, хранится в таблице notifications.
class NewArticleNotification extends Notification
{
    use Queueable;

    public function __construct(public Article $article)
    {
    }

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Данные, которые сохраняются в notifications.data.
     *
     * @return array<string, mixed>
     */
    public function toDatabase(object $notifiable): array
    {
        return [
            'article_id' => $this->article->id,
            'article_title' => $this->article->title,
        ];
    }
}
