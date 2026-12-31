<?php

namespace App\Livewire\Admin\Settings;

use App\Models\SiteSetting;
use Livewire\Component;

class Index extends Component
{
    public string $site_name = '';
    public string $tagline = '';
    public string $meta_description = '';

    public function mount()
    {
        $s = SiteSetting::current();
        $this->site_name = $s->site_name ?? 'JV237';
        $this->tagline = $s->tagline ?? '';
        $this->meta_description = $s->meta_description ?? '';
    }

    public function save()
    {
        $s = SiteSetting::first() ?? new SiteSetting();
        $s->fill([
            'site_name' => $this->site_name,
            'tagline' => $this->tagline,
            'meta_description' => $this->meta_description,
        ])->save();

        session()->flash('success', 'Paramètres enregistrés.');
    }

    public function render()
    {
        return view('livewire.admin.settings.index')
            ->layout('layouts.admin', ['title' => 'Paramètres du site']);
    }
}
