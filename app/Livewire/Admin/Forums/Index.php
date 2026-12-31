<?php

namespace App\Livewire\Admin\Forums;

use App\Models\ForumTopic;
use Livewire\Component;

class Index extends Component
{
    public function togglePin(int $id)
    {
        $t = ForumTopic::findOrFail($id);
        $t->update(['is_pinned' => !$t->is_pinned]);
    }

    public function delete(int $id)
    {
        ForumTopic::findOrFail($id)->delete();
        session()->flash('success', 'Sujet supprimé.');
    }

    public function render()
    {
        return view('livewire.admin.forums.index', [
            'topics' => ForumTopic::with('user')->latest()->get(),
        ])->layout('layouts.admin', ['title' => 'Modération Forums']);
    }
}
