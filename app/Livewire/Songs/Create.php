<?php

namespace App\Livewire\Songs;

use App\Livewire\Forms\SongForm;
use App\Models\Song;
use Livewire\Component;

class Create extends Component
{
    public SongForm $form;

    public function mount(Song $song)
    {
        $this->form->setSongModel($song);
    }

    public function save()
    {
        $this->form->store();

        return $this->redirectRoute('songs.index', navigate: true);
    }

    public function render()
    {
        return view('livewire.song.create');
    }
}
