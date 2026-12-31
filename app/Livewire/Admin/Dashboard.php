<?php

namespace App\Livewire\Admin;

use App\Models\Article;
use App\Models\ForumTopic;
use App\Models\Game;
use App\Models\User;
use Livewire\Component;

class Dashboard extends Component
{
    public function render()
    {
        return view('livewire.admin.dashboard', [
            'articlesCount' => Article::count(),
            'gamesCount' => Game::count(),
            'topicsCount' => ForumTopic::count(),
            'usersCount' => User::count(),
            'recentArticles' => Article::with('category')->latest()->take(6)->get(),
        ])->layout('layouts.admin', ['title' => 'Tableau de bord']);
    }
}
