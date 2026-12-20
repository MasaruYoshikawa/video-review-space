<?php

namespace App\Livewire\Demos;

use App\Livewire\Concerns\HandlesDemoComments;
use App\Livewire\Forms\DemoForm;
use App\Models\Demo;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Edit extends Component
{
    use HandlesDemoComments;

    public DemoForm $form;

    public function mount(Demo $demo)
    {
        $canEdit = $demo->user_id === Auth::id() || ($demo->song && $demo->song->isEditableBy(Auth::id()));
        abort_unless($canEdit, 403);

        $this->form->setDemoModel($demo, $demo->song_id);
    }

    public function addComment(): void
    {
        $demo = $this->form->demoModel;
        $canEdit = $demo && ($demo->user_id === Auth::id() || ($demo->song && $demo->song->isEditableBy(Auth::id())));
        abort_unless($canEdit, 403);

        $this->storeCommentForDemo($demo);
    }

    public function render()
    {
        $comments = $this->fetchDemoComments();

        return view('livewire.demo.edit', compact('comments'));
    }
}
