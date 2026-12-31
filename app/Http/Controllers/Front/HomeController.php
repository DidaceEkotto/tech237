<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\ForumTopic;
use App\Models\Game;
use App\Models\Newsletter;
use Illuminate\Http\Request;
use Inertia\Inertia;

class HomeController extends Controller
{
    public function index()
    {
        $baseQuery = fn () => Article::with(['category', 'author', 'game'])
            ->withCount('allComments')
            ->where('is_published', true)
            ->orderByDesc('published_at');

        $heroArticles = $baseQuery()->where('is_featured', true)->take(5)->get();
        if ($heroArticles->count() < 5) {
            $heroArticles = $baseQuery()->take(5)->get();
        }

        $latestArticles = $baseQuery()->take(10)->get();
        $testArticles = $baseQuery()->where('type', 'test')->take(6)->get();
        $astuceArticles = $baseQuery()->where('type', 'astuce')->take(6)->get();
        $videoArticles = $baseQuery()->where('type', 'video')->take(4)->get();
        $techArticles = $baseQuery()->whereIn('type', ['tech', 'guide'])->take(6)->get();

        $releasedGames = Game::where('status', 'released')->orderBy('rank_order')->take(10)->get();
        $upcomingGames = Game::where('status', 'upcoming')->orderBy('rank_order')->take(10)->get();
        $popularGames = Game::where('status', 'popular')->orderBy('rank_order')->take(10)->get();

        $topForums = ForumTopic::with(['user', 'game'])
            ->orderByDesc('is_pinned')
            ->orderByDesc('views_count')
            ->take(8)
            ->get();

        return Inertia::render('Home', [
            'heroArticles' => $heroArticles,
            'latestArticles' => $latestArticles,
            'testArticles' => $testArticles,
            'astuceArticles' => $astuceArticles,
            'videoArticles' => $videoArticles,
            'techArticles' => $techArticles,
            'releasedGames' => $releasedGames,
            'upcomingGames' => $upcomingGames,
            'popularGames' => $popularGames,
            'topForums' => $topForums,
        ]);
    }

    public function search(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        if (mb_strlen($q) < 2) {
            return response()->json(['articles' => [], 'games' => []]);
        }

        $articles = Article::with('category')
            ->where('is_published', true)
            ->where(function ($query) use ($q) {
                $query->where('title', 'like', "%{$q}%")
                    ->orWhere('summary', 'like', "%{$q}%");
            })
            ->orderByDesc('published_at')
            ->take(6)
            ->get(['id', 'title', 'slug', 'type', 'featured_image', 'category_id']);

        $games = Game::where('title', 'like', "%{$q}%")
            ->take(4)
            ->get(['id', 'title', 'slug', 'cover_image']);

        return response()->json([
            'articles' => $articles,
            'games' => $games,
        ]);
    }

    public function subscribeNewsletter(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email|max:255',
        ]);

        Newsletter::firstOrCreate(['email' => $validated['email']]);

        return back()->with('success', 'Inscription à la newsletter confirmée !');
    }
}
