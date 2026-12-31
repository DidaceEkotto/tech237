<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\ForumReply;
use App\Models\ForumTopic;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Inertia\Inertia;

class ForumController extends Controller
{
    public function index(Request $request)
    {
        $platform = $request->query('plateforme');

        $query = ForumTopic::with(['user', 'game'])
            ->orderByDesc('is_pinned')
            ->orderByDesc('last_reply_at')
            ->orderByDesc('id');

        if ($platform) {
            $query->where('platform_slug', $platform);
        }

        return Inertia::render('Forums/Index', [
            'topics' => $query->paginate(15),
            'activePlatform' => $platform,
        ]);
    }

    public function show(string $slug)
    {
        $topic = ForumTopic::with(['user', 'game', 'replies.user'])
            ->where('slug', $slug)
            ->firstOrFail();

        $topic->increment('views_count');

        return Inertia::render('Forums/Show', [
            'topic' => $topic,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|min:4|max:180',
            'content' => 'required|string|min:5|max:5000',
            'platform_slug' => 'nullable|string|max:50',
        ]);

        $slug = Str::slug($validated['title']) . '-' . Str::random(5);

        $topic = ForumTopic::create([
            'user_id' => Auth::id(),
            'platform_slug' => $validated['platform_slug'] ?: null,
            'title' => $validated['title'],
            'slug' => $slug,
            'content' => $validated['content'],
            'last_reply_at' => now(),
        ]);

        return redirect()->route('forums.show', $topic->slug)->with('success', 'Sujet créé avec succès !');
    }

    public function reply(Request $request, string $slug)
    {
        $topic = ForumTopic::where('slug', $slug)->firstOrFail();
        if ($topic->is_locked) {
            return back()->with('error', 'Ce sujet est verrouillé.');
        }

        $validated = $request->validate([
            'content' => 'required|string|min:2|max:4000',
        ]);

        ForumReply::create([
            'topic_id' => $topic->id,
            'user_id' => Auth::id(),
            'content' => $validated['content'],
        ]);

        $topic->increment('replies_count');
        $topic->update(['last_reply_at' => now()]);

        return back()->with('success', 'Réponse publiée !');
    }
}
