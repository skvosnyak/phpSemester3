<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Новая статья</title>
</head>
<body style="margin: 0; padding: 24px; background-color: #f2f2f2; font-family: Arial, sans-serif; color: #282828;">
    <table width="100%" cellpadding="0" cellspacing="0" style="max-width: 600px; margin: 0 auto; background-color: #ffffff; border-radius: 8px;">
        <tr>
            <td style="padding: 24px;">
                <h1 style="margin: 0 0 16px; font-size: 20px;">Добавлена новая статья</h1>

                <h2 style="margin: 0 0 8px; font-size: 18px;">{{ $article->title }}</h2>
                <p style="margin: 0 0 16px; font-size: 13px; color: #7c6f64;">
                    {{ $article->created_at->format('d.m.Y H:i') }}
                </p>

                <p style="margin: 0 0 24px; line-height: 1.6;">{{ $article->description }}</p>

                <a href="{{ route('articles.show', $article) }}"
                   style="display: inline-block; padding: 10px 20px; background-color: #458588; color: #ffffff; text-decoration: none; border-radius: 4px;">
                    Открыть статью
                </a>
            </td>
        </tr>
    </table>
</body>
</html>
