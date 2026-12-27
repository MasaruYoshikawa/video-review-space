<?php

namespace App\Livewire\Demos;

use App\Livewire\Concerns\HandlesDemoAiReview;
use App\Livewire\Concerns\HandlesDemoComments;
use App\Livewire\Forms\DemoForm;
use App\Models\Demo;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class ShowListener extends Component
{
    use HandlesDemoAiReview;
    use HandlesDemoComments;

    public DemoForm $form;

    public function mount(Demo $demo)
    {
        abort_unless($demo->song && $demo->song->isReadableByListener(Auth::id()), 403);

        $this->form->setDemoModel($demo, $demo->song_id);
    }

    public function addComment()
    {
        $demo = $this->form->demoModel;
        abort_unless($demo && $demo->song && $demo->song->isReadableByListener(Auth::id()), 403);

        $this->storeCommentForDemo($demo);
    }

    public function render()
    {
        $comments = $this->fetchDemoComments();

        $backRoute = $this->form->song_id
            ? route('songs.listener.show', $this->form->song_id)
            : route('songs.listener.index');

        return view('livewire.demo.show', compact('comments', 'backRoute'));
    }
}
