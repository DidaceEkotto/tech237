<?php

namespace App\Livewire\Admin\Games;

use App\Models\Game;
use Illuminate\Support\Str;
use Livewire\Component;

class Index extends Component
{
    public ?int $gameId = null;
    public string $title = '';
    public string $developer = '';
    public string $status = 'released';
    public int $rank_order = 1;
    public string $cover_image = '';
    public string $summary = '';

    public function edit(int $id)
    {
        $g = Game::findOrFail($id);
        $this->gameId = $g->id;
        $this->title = $g->title;
        $this->developer = $g->developer ?? '';
        $this->status = $g->status;
        $this->rank_order = $g->rank_order;
        $this->cover_image = $g->cover_image ?? '';
        $this->summary = $g->summary ?? '';
    }

    public function save()
    {
        $this->validate([
            'title' => 'required|string|max:255',
            'status' => 'required|string',
        ]);

        $data = [
            'title' => $this->title,
            'slug' => $this->gameId ? Game::findOrFail($this->gameId)->slug : Str::slug($this->title),
            'developer' => $this->developer ?: null,
            'status' => $this->status,
            'rank_order' => $this->rank_order,
            'cover_image' => $this->cover_image ?: 'https://images.unsplash.com/photo-1511512578047-dfb367046420?auto=format&fit=crop&w=600&q=80',
            'summary' => $this->summary ?: null,
        ];

        if ($this->gameId) {
            Game::findOrFail($this->gameId)->update($data);
        } else {
            Game::create($data);
        }

        $this->reset(['gameId', 'title', 'developer', 'cover_image', 'summary']);
        $this->status = 'released';
        $this->rank_order = 1;
        session()->flash('success', 'Jeu enregistré.');
    }

    public function delete(int $id)
    {
        Game::findOrFail($id)->delete();
        session()->flash('success', 'Jeu supprimé.');
    }

    public function render()
    {
        return view('livewire.admin.games.index', [
            'games' => Game::orderBy('rank_order')->get(),
        ])->layout('layouts.admin', ['title' => 'Gestion des Jeux']);
    }
}
