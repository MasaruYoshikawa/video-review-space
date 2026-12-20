<?php

namespace App\Livewire\Concerns;

use App\Models\Comment;
use App\Models\Demo;
use Illuminate\Support\Facades\Auth;

trait HandlesDemoComments
{
    public ?int $timestampSeconds = null;

    /**
     * Validate and persist a comment (with optional playback timestamp) for an authorized demo.
     */
    protected function storeCommentForDemo(Demo $demo): void
    {
        $this->validate([
            'form.comment' => ['required', 'string', 'max:255'],
            'timestampSeconds' => ['nullable', 'integer', 'min:0', 'max:86400'],
        ]);

        Comment::create([
            'comment' => $this->form->comment,
            'timestamp_seconds' => $this->timestampSeconds,
            'demo_id' => $demo->id,
            'user_id' => Auth::id(),
        ]);

        $this->form->comment = '';
        $this->timestampSeconds = null;
    }

    /**
     * Format the currently staged comment timestamp for display.
     */
    public function formattedTimestampInput(): ?string
    {
        if ($this->timestampSeconds === null) {
            return null;
        }

        $total = $this->timestampSeconds;
        $hours = intdiv($total, 3600);
        $minutes = intdiv($total % 3600, 60);
        $seconds = $total % 60;

        return $hours > 0
            ? sprintf('%d:%02d:%02d', $hours, $minutes, $seconds)
            : sprintf('%02d:%02d', $minutes, $seconds);
    }

    public function commentDelete($commentId): void
    {
        Comment::where('id', '=', $commentId)
            ->where('demo_id', '=', $this->form->demoModel->id)
            ->where('user_id', '=', Auth::id())
            ->delete();
    }

    protected function fetchDemoComments()
    {
        return Comment::with('user')
            ->where('demo_id', '=', $this->form->demoModel->id)
            ->orderByDesc('created_at')
            ->get();
    }
}
