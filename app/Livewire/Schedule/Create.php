<?php

namespace App\Livewire\Schedule;

use Carbon\Carbon;
use App\Models\Group;
use Livewire\Component;
use App\Models\Schedule;
use App\Models\GroupUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Locked;

class Create extends Component
{
    #[Locked]
    public $group;
    public $title;
    public $start;
    public $end;
    public $startTime;
    public $endTime;
    public $description;
    public $color;

    public function mount(Request $request, $group_id = null)
    {
        $this->group = $group_id ?? $request->input('group_id');

        $isMember = GroupUser::where('user_id', '=', Auth::id())
            ->where('group_id', '=', $this->group)
            ->where('tentative', '<>', true)
            ->exists();

        if (! $isMember) {
            abort(403, 'Unauthorized action.');
        }

        $today = now()->toDateString();
        $this->start = $today;
        $this->end = $today;
        $this->color = '#f6b73c';
    }

    public function render()
    {
        $group_id = $this->group;

        return view('livewire.schedule.create', compact('group_id'));
    }

    public function save()
    {
        $group_id = $this->group;

        // Authorize that user belongs to the group
        $isMember = GroupUser::where('user_id', '=', Auth::id())
            ->where('group_id', '=', $group_id)
            ->where('tentative', '<>', true)
            ->exists();

        if (! $isMember) {
            abort(403, 'Unauthorized action.');
        }

        $this->start = $this->normalizeDate($this->start);
        $this->end = $this->normalizeDate($this->end);

        $this->validate([
            'title' => ['required', 'string', 'max:255'],
            'start' => ['required', 'date'],
            'end' => ['nullable', 'date', 'after_or_equal:start'],
            'startTime' => ['nullable', 'date_format:H:i'],
            'endTime' => ['nullable', 'date_format:H:i'],
            'description' => ['nullable', 'string', 'max:2000'],
            'color' => ['nullable', 'string', 'max:20'],
        ]);

        $item = new Schedule();
        $item->group_id = $group_id;
        $item->user_id = Auth::id();
        $item->title = $this->title;

        $startTime = empty($this->startTime) ? '00:00:00' : $this->startTime . ':00';
        $item->start = $this->start . ' ' . $startTime;

        $endTime = empty($this->endTime) ? '00:00:00' : $this->endTime . ':00';
        if (! empty($this->startTime) || ! empty($this->endTime) || ($this->end && $this->end !== $this->start)) {
            $item->end = ($this->end ?: $this->start) . ' ' . $endTime;
        }

        $item->description = $this->description;
        $item->color = $this->color ?: '#f6b73c';
        $item->save();

        session()->flash('schedule_added', 'スケジュールを追加しました。');
    }

    private function normalizeDate(?string $value): ?string
    {
        $trimmed = trim((string) ($value ?? ''));

        return $trimmed === '' ? null : str_replace('/', '-', $trimmed);
    }

}
