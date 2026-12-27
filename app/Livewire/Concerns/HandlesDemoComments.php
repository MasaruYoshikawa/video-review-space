<?php

namespace App\Livewire\Concerns;

use App\Models\Comment;
use App\Models\Demo;
use Illuminate\Support\Facades\Auth;

trait HandlesDemoComments
{
    public ?int $timestampSeconds = null;

    public string $commentFilter = 'all';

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

    public function setCommentFilter(string $filter): void
    {
        if (in_array($filter, ['all', 'unresolved', 'resolved'], true)) {
            $this->commentFilter = $filter;
        }
    }

    public function canResolveComment(Comment $comment): bool
    {
        $userId = Auth::id();
        if (! $userId) {
            return false;
        }

        if ($comment->user_id === $userId) {
            return true;
        }

        $demo = $this->form->demoModel ?? null;

        return $demo && ($demo->user_id === $userId || ($demo->song && $demo->song->isEditableBy($userId)));
    }

    public function toggleCommentResolved(int $commentId): void
    {
        $demo = $this->form->demoModel ?? null;
        abort_unless($demo !== null, 404);

        $comment = Comment::where('id', $commentId)
            ->where('demo_id', $demo->id)
            ->firstOrFail();

        abort_unless($this->canResolveComment($comment), 403);

        if ($comment->isResolved()) {
            $comment->update([
                'resolved_at' => null,
                'resolved_by_user_id' => null,
            ]);
        } else {
            $comment->update([
                'resolved_at' => now(),
                'resolved_by_user_id' => Auth::id(),
            ]);
        }
    }

    public function commentDelete($commentId): void
    {
        Comment::where('id', '=', $commentId)
            ->where('demo_id', '=', $this->form->demoModel->id)
            ->where('user_id', '=', Auth::id())
            ->delete();
    }

    /**
     * @return array{all: int, unresolved: int, resolved: int}
     */
    public function commentCounts(): array
    {
        $demoId = $this->form->demoModel?->id;
        if (! $demoId) {
            return ['all' => 0, 'unresolved' => 0, 'resolved' => 0];
        }

        $all = Comment::where('demo_id', $demoId)->count();
        $resolved = Comment::where('demo_id', $demoId)->whereNotNull('resolved_at')->count();

        return [
            'all' => $all,
            'unresolved' => $all - $resolved,
            'resolved' => $resolved,
        ];
    }

    protected function fetchDemoComments()
    {
        $query = Comment::with(['user', 'resolvedBy'])
            ->where('demo_id', '=', $this->form->demoModel->id);

        if ($this->commentFilter === 'unresolved') {
            $query->whereNull('resolved_at');
        } elseif ($this->commentFilter === 'resolved') {
            $query->whereNotNull('resolved_at');
        }

        return $query
            ->orderByRaw('resolved_at IS NOT NULL')
            ->orderByDesc('created_at')
            ->get();
    }
}
