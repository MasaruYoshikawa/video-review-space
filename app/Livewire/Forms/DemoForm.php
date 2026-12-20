<?php

namespace App\Livewire\Forms;

use Livewire\Form;
use App\Models\Demo;
use App\Models\Song;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Auth;

class DemoForm extends Form
{

    use WithFileUploads;

    public ?Demo $demoModel;
    public ?Song $songModel;

    public $demo_id = '';
    public $demo_name = '';
    public $song_id = '';
    public $song_name = '';
    public $user_id = '';
    public $file_name = '';
    public $description = '';
    public $comment= '';

    public function rules(): array
    {
        return [
			'demo_name' => 'required|string',
			'song_id' => 'required',
			'user_id' => 'required',
			'description' => '',
        ];
    }

    public function setDemoModel(Demo $demoModel, ?int $songid = null): void
    {
        $resolvedSongId = $songid ?? $demoModel->song_id;
        $song = $resolvedSongId ? Song::find($resolvedSongId) : null;

        $this->demoModel = $demoModel;
        $this->demo_id = $this->demoModel->id;
        $this->demo_name = $this->demoModel->demo_name;
        $this->song_id = $resolvedSongId ?? '';
        $this->song_name = $song?->song_name ?? '';
        $this->user_id = Auth::id();
        $this->file_name = $this->demoModel->file_name;
        $this->description = $this->demoModel->description;
        $this->comment = $this->demoModel->comment ?? '';
    }

    public function store(): int
    {

        $id = $this->demoModel->create($this->validate())->id;

        return $id;
        // $this->reset();
    }

    public function update(): void
    {
        $this->demoModel->update($this->validate());

        $this->reset();
    }
}
