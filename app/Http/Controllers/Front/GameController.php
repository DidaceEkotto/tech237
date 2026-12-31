<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Game;
use Inertia\Inertia;

class GameController extends Controller
{
    public function index()
    {
        $games = Game::orderBy('rank_order')->orderByDesc('id')->paginate(16);

        return Inertia::render('Games/Index', [
            'games' => $games,
        ]);
    }

    public function show(string $slug)
    {
        $game = Game::with([
            'articles' => fn ($q) => $q->with('category')->where('is_published', true)->orderByDesc('published_at'),
            'forumTopics' => fn ($q) => $q->with('user')->orderByDesc('last_reply_at')->take(5),
        ])->where('slug', $slug)->firstOrFail();

        return Inertia::render('Games/Show', [
            'game' => $game,
        ]);
    }
}
