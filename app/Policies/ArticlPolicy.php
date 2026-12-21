<?php

namespace App\Policies;

use App\Models\Articl;
use App\Models\User;

class ArticlPolicy
{
    /**
     * Просмотр статьи в кабинете журнала: её автор или любой редактор.
     */
    public function view(User $user, Articl $article): bool
    {
        return $this->isOwner($user, $article) || $user->hasRole('redactor');
    }

    /**
     * Изменять содержимое статьи может только её автор.
     */
    public function update(User $user, Articl $article): bool
    {
        return $this->isOwner($user, $article);
    }

    /**
     * Редактор может взять статью без редактора (назначить себя)
     * и управлять статусом только той статьи, которая назначена на него.
     */
    public function redact(User $user, Articl $article): bool
    {
        if (! $user->hasRole('redactor')) {
            return false;
        }

        return $article->redactor_id === null
            || (int) $article->redactor_id === (int) $user->id;
    }

    /**
     * Просматривать список всех статей могут только редакторы.
     */
    public function viewAll(User $user): bool
    {
        return $user->hasRole('redactor');
    }

    private function isOwner(User $user, Articl $article): bool
    {
        return (int) $article->author_id === (int) $user->id;
    }
}
