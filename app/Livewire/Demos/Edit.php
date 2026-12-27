<?php

namespace App\Livewire\Demos;

use App\Livewire\Concerns\HandlesDemoAiReview;
use App\Livewire\Concerns\HandlesDemoComments;
use App\Livewire\Forms\DemoForm;
use App\Models\Demo;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Edit extends Component
{
    use HandlesDemoAiReview;
    use HandlesDemoComments;

    public DemoForm $form;

    public function mount(Demo $demo)
    {
        $canEdit = $demo->user_id === Auth::id() || ($demo->song && $demo->song->isEditableBy(Auth::id()));
        abort_unless($canEdit, 403);

        $this->form->setDemoModel($demo, $demo->song_id);
    }

    public function updateCut(): void
    {
        $demo = $this->form->demoModel;
        $canEdit = $demo && ($demo->user_id === Auth::id() || ($demo->song && $demo->song->isEditableBy(Auth::id())));
        abort_unless($canEdit, 403);

        $validated = $this->validate([
            'form.demo_name' => ['required', 'string', 'max:255'],
            'form.description' => ['nullable', 'string', 'max:1000'],
        ]);

        $demo->update([
            'demo_name' => $validated['form']['demo_name'],
            'description' => $validated['form']['description'] ?? '',
        ]);

        $this->form->setDemoModel($demo->fresh(), $demo->song_id);

        session()->flash('cut_updated', __('demo.updated'));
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
