<?php

namespace App\Livewire\Demos;

use App\Jobs\GenerateDemoAudioPreview;
use App\Jobs\GenerateVideoPreview;
use App\Livewire\Forms\DemoForm;
use App\Models\Demo;
use App\Models\Song;
use App\Services\UploadPolicyService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithFileUploads;

class Create extends Component
{
    use WithFileUploads;

    public DemoForm $form;

    public $demo_file;

    #[Locked]
    public $songid;

    public function mount(Demo $demo, int $songid)
    {
        $song = Song::findOrFail($songid);
        abort_unless($song->isEditableBy(Auth::id()), 403);

        $this->songid = $songid;
        $this->form->setDemoModel($demo, $songid);
    }

    public function save(UploadPolicyService $policy)
    {
        $song = Song::findOrFail($this->songid);
        abort_unless($song->isEditableBy(Auth::id()), 403);

        $demo_file = $this->demo_file;

        if (is_null($demo_file)) {
            session()->flash('message', 'ファイルが正しく添付されていません。添付後、「アップロードしています・・」のメッセージが消えてから追加ボタンを押してください。');

            return redirect()->route('songs.edit', ['song' => $this->songid]);
        }

        $size = (int) ($demo_file->getSize() ?: 0);
        $extension = strtolower($demo_file->getClientOriginalExtension() ?: $demo_file->extension());
        $error = $policy->validateUpload(Auth::user(), $size, $extension);

        if ($error !== null) {
            session()->flash('message', $error);

            return redirect()->route('songs.edit', ['song' => $this->songid]);
        }

        $this->form->validate();
        $diskName = (string) config('filesystems.uploads_disk', 'local');
        $path = $demo_file->store('demos/' . $this->songid, $diskName);
        $isVideo = $policy->isVideoExtension($extension);

        try {
            $demo_id = $this->form->store();
            Demo::where('id', '=', $demo_id)->update([
                'file_name' => $path,
                'storage_disk' => $diskName,
                'mime_type' => $demo_file->getMimeType(),
                'file_size_bytes' => $size,
                'transcode_status' => $isVideo ? 'pending' : 'ready',
            ]);

            if ($isVideo) {
                GenerateVideoPreview::dispatch($demo_id);
            } else {
                GenerateDemoAudioPreview::dispatch($demo_id);
            }
        } catch (\Throwable $th) {
            Storage::disk($diskName)->delete($path);
            throw $th;
        }

        return redirect()->route('songs.edit', ['song' => $this->songid]);
    }

    public function render()
    {
        $uploadsDisk = (string) config('filesystems.uploads_disk', 'local');
        $usesDirectCloudUpload = in_array($uploadsDisk, ['s3', 'r2'], true);

        return view('livewire.demo.create', [
            'usesDirectCloudUpload' => $usesDirectCloudUpload,
            'uploadsDisk' => $uploadsDisk,
        ]);
    }
}
