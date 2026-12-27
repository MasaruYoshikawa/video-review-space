<?php

namespace App\Livewire\Demos;

use App\Livewire\Concerns\HandlesDemoAiReview;
use App\Livewire\Concerns\HandlesDemoComments;
use App\Livewire\Forms\DemoForm;
use App\Models\Demo;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Show extends Component
{
    use HandlesDemoAiReview;
    use HandlesDemoComments;

    public DemoForm $form;

    public function mount(Demo $demo)
    {
        $canView = $demo->user_id === Auth::id() || ($demo->song && $demo->song->isAccessibleBy(Auth::id()));
        abort_unless($canView, 403);

        $this->form->setDemoModel($demo, $demo->song_id);
    }

    public function addComment(): void
    {
        $demo = $this->form->demoModel;
        $canView = $demo && ($demo->user_id === Auth::id() || ($demo->song && $demo->song->isAccessibleBy(Auth::id())));
        abort_unless($canView, 403);

        $this->storeCommentForDemo($demo);
    }

    public function render()
    {
        $comments = $this->fetchDemoComments();

        $backRoute = $this->form->song_id
            ? route('songs.show', $this->form->song_id)
            : route('demos.index');

        return view('livewire.demo.show', compact('comments', 'backRoute'));
    }
}
