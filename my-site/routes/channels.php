<?php

// Канал 'articles' публичный (App\Events\NewArticleEvent) и авторизации не требует.
// Здесь регистрируются только приватные и presence-каналы через Broadcast::channel().
