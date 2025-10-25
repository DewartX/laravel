<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Article;
use Illuminate\Auth\Access\Response;

class ArticlePolicy
{
    public function viewAny(User $user)
    {
        return true; // Все могут просматривать список
    }

    public function view(User $user, Article $article)
    {
        return true; // Все могут просматривать статьи
    }

    public function create(User $user)
    {
        return $user->isModerator()
            ? Response::allow()
            : Response::deny('Только модераторы могут создавать статьи.');
    }

    public function update(User $user, Article $article)
    {
        return $user->isModerator()
            ? Response::allow()
            : Response::deny('Только модераторы могут редактировать статьи.');
    }

    public function delete(User $user, Article $article)
    {
        return $user->isModerator()
            ? Response::allow()
            : Response::deny('Только модераторы могут удалять статьи.');
    }
}