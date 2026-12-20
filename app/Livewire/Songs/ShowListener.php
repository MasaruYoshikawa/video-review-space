<?php

namespace App\Livewire\Songs;

use App\Models\Demo;
use App\Models\Song;
use Livewire\Component;
use App\Livewire\Forms\DemoForm;
use App\Livewire\Forms\SongForm;

class ShowListener extends Component
{
    public SongForm $form;
    public DemoForm $demoform;

    public function mount(Song $song)
    {
        $this->form->setSongModel($song);

        // $demo = Demo::find($song->id);

        // $this->demoform->setDemoModel($demo);

    }

    public function render()
    {

        $song = Song::find($this->form->songModel->id);
        $demos = Demo::where('song_id', '=', $this->form->songModel->id)
            ->orderByDesc('is_pinned')
            ->orderByDesc('created_at')
            ->get();

        return view('livewire.song.show', compact('song', 'demos'));

        // return view('livewire.song.show', ['song' => $this->form->songModel, 'demos' => $this->demoform->demoModel]);

        // return view('livewire.song.index', compact('songs'))
        // ->with('i', $this->getPage() * $songs->perPage());

    }
}
