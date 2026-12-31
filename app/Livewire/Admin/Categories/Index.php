<?php

namespace App\Livewire\Admin\Categories;

use App\Models\Category;
use Illuminate\Support\Str;
use Livewire\Component;

class Index extends Component
{
    public string $name = '';
    public string $color = '#0b495e';

    public function save()
    {
        $this->validate(['name' => 'required|string|max:120']);
        Category::create([
            'name' => $this->name,
            'slug' => Str::slug($this->name),
            'color' => $this->color,
        ]);
        $this->reset(['name']);
        session()->flash('success', 'Catégorie créée.');
    }

    public function delete(int $id)
    {
        Category::findOrFail($id)->delete();
    }

    public function render()
    {
        return view('livewire.admin.categories.index', [
            'categories' => Category::orderBy('order')->get(),
        ])->layout('layouts.admin', ['title' => 'Catégories']);
    }
}
