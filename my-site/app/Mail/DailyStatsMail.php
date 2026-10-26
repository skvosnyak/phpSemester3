<?php

namespace App\Mail;

use Carbon\CarbonInterface;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Collection;

class DailyStatsMail extends Mailable
{
    use Queueable;
    use SerializesModels;

    /**
     * @param  Collection  $articles  просмотры по статьям: article_id, views_count, article
     */
    public function __construct(
        public CarbonInterface $date,
        public int $viewsCount,
        public Collection $articles,
        public int $commentsCount,
    ) {
    }

    public function build(): static
    {
        return $this
            ->subject('Статистика сайта за ' . $this->date->format('d.m.Y'))
            ->view('mail.daily-stats');
    }
}
