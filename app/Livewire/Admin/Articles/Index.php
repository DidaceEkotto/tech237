<?php

namespace App\Livewire\Admin\Articles;

use App\Models\Article;
use App\Models\Category;
use App\Models\Game;
use Illuminate\Support\Str;
use Livewire\Component;

class Index extends Component
{
    public ?int $articleId = null;
    public string $title = '';
    public string $type = 'news';
    public ?int $category_id = null;
    public ?int $game_id = null;
    public ?int $score = null;
    public string $summary = '';
    public string $content = '';
    public string $featured_image = '';
    public bool $is_featured = false;
    public bool $is_published = true;

    public function edit(int $id)
    {
        $a = Article::findOrFail($id);
        $this->articleId = $a->id;
        $this->title = $a->title;
        $this->type = $a->type;
        $this->category_id = $a->category_id;
        $this->game_id = $a->game_id;
        $this->score = $a->score;
        $this->summary = $a->summary ?? '';
        $this->content = $a->content;
        $this->featured_image = $a->featured_image ?? '';
        $this->is_featured = $a->is_featured;
        $this->is_published = $a->is_published;
    }

    public function resetForm()
    {
        $this->reset(['articleId', 'title', 'type', 'category_id', 'game_id', 'score', 'summary', 'content', 'featured_image', 'is_featured']);
        $this->type = 'news';
        $this->is_published = true;
    }

    public function save()
    {
        $this->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|string',
            'content' => 'required|string',
            'score' => 'nullable|integer|min:0|max:20',
        ]);

        $data = [
            'title' => $this->title,
            'slug' => $this->articleId ? Article::findOrFail($this->articleId)->slug : Str::slug($this->title) . '-' . rand(100, 999),
            'type' => $this->type,
            'category_id' => $this->category_id ?: null,
            'game_id' => $this->game_id ?: null,
            'score' => $this->type === 'test' ? $this->score : null,
            'summary' => $this->summary ?: null,
            'content' => $this->content,
            'featured_image' => $this->featured_image ?: 'https://images.unsplash.com/photo-1542751371-adc38448a05e?auto=format&fit=crop&w=1200&q=80',
            'is_featured' => $this->is_featured,
            'is_published' => $this->is_published,
            'published_at' => now(),
        ];

        if ($this->articleId) {
            Article::findOrFail($this->articleId)->update($data);
            session()->flash('success', 'Article mis à jour.');
        } else {
            Article::create($data);
            session()->flash('success', 'Article créé.');
        }

        $this->resetForm();
    }

    public function delete(int $id)
    {
        Article::findOrFail($id)->delete();
        session()->flash('success', 'Article supprimé.');
    }

    public function render()
    {
        return view('livewire.admin.articles.index', [
            'articles' => Article::with('category')->latest()->get(),
            'categories' => Category::orderBy('order')->get(),
            'games' => Game::orderBy('title')->get(),
        ])->layout('layouts.admin', ['title' => 'Gestion des Articles']);
    }
}
