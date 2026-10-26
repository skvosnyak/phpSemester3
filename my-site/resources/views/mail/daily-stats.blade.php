<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Статистика сайта</title>
</head>
<body style="margin: 0; padding: 24px; background-color: #f2f2f2; font-family: Arial, sans-serif; color: #282828;">
    <table width="100%" cellpadding="0" cellspacing="0" style="max-width: 600px; margin: 0 auto; background-color: #ffffff; border-radius: 8px;">
        <tr>
            <td style="padding: 24px;">
                <h1 style="margin: 0 0 16px; font-size: 20px;">Статистика за {{ $date->format('d.m.Y') }}</h1>

                <p style="margin: 0 0 8px;">Просмотров новостей: <strong>{{ $viewsCount }}</strong></p>
                <p style="margin: 0 0 24px;">Новых комментариев: <strong>{{ $commentsCount }}</strong></p>

                @if ($articles->isNotEmpty())
                    <h2 style="margin: 0 0 8px; font-size: 16px;">Просмотры по новостям</h2>
                    <table width="100%" cellpadding="6" cellspacing="0" style="border-collapse: collapse; font-size: 14px;">
                        @foreach ($articles as $row)
                            <tr style="border-bottom: 1px solid #e0e0e0;">
                                <td>
                                    <a href="{{ route('articles.show', $row->article_id) }}" style="color: #458588; text-decoration: none;">
                                        {{ $row->article?->title ?? 'Новость #' . $row->article_id }}
                                    </a>
                                </td>
                                <td align="right" style="white-space: nowrap;">{{ $row->views_count }}</td>
                            </tr>
                        @endforeach
                    </table>
                @else
                    <p style="margin: 0; color: #7c6f64;">Сегодня новости никто не открывал.</p>
                @endif
            </td>
        </tr>
    </table>
</body>
</html>
