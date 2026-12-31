<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Game;
use App\Models\Platform;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class ArticleController extends Controller
{
    private function sidebarData(): array
    {
        return [
            'upcomingGames' => Game::orderBy('rank_order')->take(8)->get(),
            'latestNewsSidebar' => Article::with('category')
                ->where('is_published', true)
                ->orderByDesc('published_at')
                ->take(5)
                ->get(),
            'techNewsSidebar' => Article::with('category')
                ->where('is_published', true)
                ->whereIn('type', ['tech', 'guide'])
                ->orderByDesc('published_at')
                ->take(4)
                ->get(),
        ];
    }

    public function index(Request $request, ?string $type = null)
    {
        $query = Article::with(['category', 'author', 'game'])
            ->withCount('allComments')
            ->where('is_published', true)
            ->orderByDesc('published_at');

        if ($type) {
            $query->where('type', $type);
        }

        $titles = [
            'news' => 'Dernières News Jeux Vidéo',
            'test' => 'Tests de Jeux Vidéo',
            'astuce' => 'Soluces, Guides & Astuces',
            'video' => 'Vidéos & Gameplay',
            'tech' => 'Actualités High-Tech & Hardware',
            'guide' => "Guides d'achat",
        ];

        return Inertia::render('Articles/Index', [
            'articles' => $query->paginate(12),
            'pageTitle' => $titles[$type] ?? 'Toutes les publications',
            'activeType' => $type,
            ...$this->sidebarData(),
        ]);
    }

    public function byCategory(string $slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();

        $articles = Article::with(['category', 'author', 'game'])
            ->withCount('allComments')
            ->where('is_published', true)
            ->where('category_id', $category->id)
            ->orderByDesc('published_at')
            ->paginate(12);

        return Inertia::render('Articles/Index', [
            'articles' => $articles,
            'pageTitle' => $category->name,
            'category' => $category,
            ...$this->sidebarData(),
        ]);
    }

    public function byPlatform(string $slug)
    {
        $platform = Platform::where('slug', $slug)->firstOrFail();

        $platformArticles = fn (?string $type = null, int $limit = 8) => Article::with(['category', 'author', 'game'])
            ->withCount('allComments')
            ->where('is_published', true)
            ->whereJsonContains('platforms_json', $platform->name)
            ->when($type, fn ($q) => $q->where('type', $type))
            ->orderByDesc('published_at')
            ->take($limit)
            ->get();

        $allArticles = $platformArticles(null, 12);
        $newsArticles = $platformArticles('news', 6);
        $testArticles = $platformArticles('test', 6);
        $astuceArticles = $platformArticles('astuce', 4);
        $videoArticles = $platformArticles('video', 4);

        $upcomingGames = Game::whereJsonContains('platforms_json', $platform->name)
            ->where('status', 'upcoming')
            ->orderBy('rank_order')
            ->take(8)
            ->get();

        $popularGames = Game::whereJsonContains('platforms_json', $platform->name)
            ->where('status', '!=', 'upcoming')
            ->orderBy('rank_order')
            ->take(8)
            ->get();

        $forums = \App\Models\ForumTopic::with(['user', 'game'])
            ->where(function ($q) use ($platform) {
                $q->where('platform_slug', $platform->slug)
                    ->orWhereNull('platform_slug');
            })
            ->orderByDesc('views_count')
            ->take(8)
            ->get();

        return Inertia::render('Platforms/Show', [
            'platform' => $platform,
            'heroArticles' => $allArticles->take(5)->values(),
            'newsArticles' => $newsArticles->count() ? $newsArticles : $allArticles->take(6)->values(),
            'testArticles' => $testArticles,
            'astuceArticles' => $astuceArticles,
            'videoArticles' => $videoArticles,
            'upcomingGames' => $upcomingGames,
            'popularGames' => $popularGames,
            'forums' => $forums,
        ]);
    }

    public function show(string $slug)
    {
        $article = Article::with([
            'category',
            'author',
            'game',
            'comments.user',
            'comments.replies.user',
        ])
            ->withCount('allComments')
            ->where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        $article->increment('views_count');

        $prevArticle = Article::where('is_published', true)
            ->where('id', '<', $article->id)
            ->orderByDesc('id')
            ->first(['id', 'title', 'slug']);

        $nextArticle = Article::where('is_published', true)
            ->where('id', '>', $article->id)
            ->orderBy('id')
            ->first(['id', 'title', 'slug']);

        $related = Article::with(['category'])
            ->withCount('allComments')
            ->where('is_published', true)
            ->where('id', '!=', $article->id)
            ->orderByDesc('published_at')
            ->take(4)
            ->get();

        return Inertia::render('Articles/Show', [
            'article' => $article,
            'relatedArticles' => $related,
            'prevArticle' => $prevArticle,
            'nextArticle' => $nextArticle,
            ...$this->sidebarData(),
        ]);
    }

    public function postComment(Request $request, string $slug)
    {
        $article = Article::where('slug', $slug)->firstOrFail();

        $validated = $request->validate([
            'content' => 'required|string|min:2|max:2000',
            'parent_id' => 'nullable|exists:comments,id',
        ]);

        Comment::create([
            'article_id' => $article->id,
            'user_id' => Auth::id(),
            'parent_id' => $validated['parent_id'] ?? null,
            'content' => $validated['content'],
        ]);

        return back()->with('success', 'Commentaire publié !');
    }
}
