<?php

use App\Livewire\Demos\Create as DemosCreate;
use App\Models\AllowUploadExtension;
use App\Models\Demo;
use App\Models\Song;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

uses(\Illuminate\Foundation\Testing\RefreshDatabase::class);

test('demo upload stores file on local disk and handles missing extension config safely', function () {
    Storage::fake('local');
    Storage::fake('public');

    $user = User::factory()->create([
        'maxDemos' => 1,
        'maxFileSize' => 15,
        'allowUploadExtension_id' => 999, // missing row should fallback safely to ['mp3']
    ]);

    $song = Song::create([
        'song_name' => 'Upload Test Song',
        'user_id' => $user->id,
        'group_type' => 1,
    ]);

    $file = UploadedFile::fake()->create('demo.mp3', 100, 'audio/mpeg');

    Livewire::actingAs($user)
        ->test(DemosCreate::class, ['songid' => $song->id])
        ->set('form.demo_name', 'First Take')
        ->set('demo_file', $file)
        ->call('save')
        ->assertRedirect('/songs/update/' . $song->id);

    $demo = Demo::where('song_id', $song->id)->first();
    expect($demo)->not->toBeNull();
    Storage::disk('local')->assertExists($demo->file_name);

    AllowUploadExtension::create(['extensions' => 'mp3']);
    $this->actingAs($user)
        ->withSession(['message' => 'Upload flash message'])
        ->get('/songs/update/' . $song->id)
        ->assertOk()
        ->assertSee('Upload flash message')
        ->assertSee('現在のプランではデモは最大1個までしか保存できません');
});
