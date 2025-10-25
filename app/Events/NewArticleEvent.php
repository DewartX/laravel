<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use App\Models\Article;

class NewArticleEvent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $article;

    public function __construct(Article $article)
    {
        $this->article = $article;
    }

    public function broadcastOn()
    {
        return new Channel('articles');
    }

    public function broadcastWith()
    {
        return [
            'article' => [
                'id' => $this->article->id,
                'title' => $this->article->title,
                'author' => $this->article->author,
                'created_at' => $this->article->created_at->format('d.m.Y H:i'),
            ]
        ];
    }
}