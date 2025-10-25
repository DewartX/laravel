<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\Article;
use App\Models\User;
use App\Mail\NewArticleNotification;
use Illuminate\Support\Facades\Mail;

class VeryLongJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $article;

    public function __construct(Article $article)
    {
        $this->article = $article;
    }

    public function handle()
    {
        // Ищем всех модерторов
        $moderators = User::where('role_id', 1)->get();
        
        foreach ($moderators as $moderator) {
            // Отправляем email каждому модератору
            Mail::to($moderator->email)->send(new NewArticleNotification($this->article));
        }
        
        // Логируем успешную отправку
        \Log::info("VeryLongJob: Email sent to moderators for article: {$this->article->title}");
    }
}