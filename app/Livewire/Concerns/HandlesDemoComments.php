<?php

namespace App\Livewire\Concerns;

use App\Models\Comment;
use App\Models\Demo;
use Illuminate\Support\Facades\Auth;

trait HandlesDemoComments
{
    public ?int $timestampSeconds = null;

    public ?string $annotationPayload = null;

    public string $commentFilter = 'all';

    /**
     * Validate and persist a comment (with optional playback timestamp & on-video drawing) for an authorized demo.
     */
    protected function storeCommentForDemo(Demo $demo): void
    {
        $this->validate([
            'form.comment' => ['required', 'string', 'max:255'],
            'timestampSeconds' => ['nullable', 'integer', 'min:0', 'max:86400'],
            'annotationPayload' => ['nullable', 'string', 'max:65535'],
        ]);

        $sanitizedAnnotation = $this->sanitizeAnnotationPayload($this->annotationPayload);

        Comment::create([
            'comment' => $this->form->comment,
            'timestamp_seconds' => $this->timestampSeconds,
            'annotation_json' => $sanitizedAnnotation,
            'demo_id' => $demo->id,
            'user_id' => Auth::id(),
        ]);

        $this->form->comment = '';
        $this->timestampSeconds = null;
        $this->annotationPayload = null;
        $this->dispatch('clear-video-annotation');
    }

    /**
     * Sanitize normalized [0..1] vector drawing shapes from the browser canvas.
     *
     * @return array{shapes: list<array<string, mixed>>}|null
     */
    protected function sanitizeAnnotationPayload(?string $raw): ?array
    {
        if (! is_string($raw) || trim($raw) === '') {
            return null;
        }

        $decoded = json_decode($raw, true);
        if (! is_array($decoded) || ! isset($decoded['shapes']) || ! is_array($decoded['shapes'])) {
            return null;
        }

        $clamp = static fn (mixed $v): float => round(max(0.0, min(1.0, (float) $v)), 4);
        $allowedTypes = ['freehand', 'arrow', 'rect', 'circle'];
        $cleanShapes = [];

        foreach (array_slice($decoded['shapes'], 0, 30) as $shape) {
            if (! is_array($shape)) {
                continue;
            }

            $type = (string) ($shape['type'] ?? '');
            if (! in_array($type, $allowedTypes, true)) {
                continue;
            }

            $color = (string) ($shape['color'] ?? '#ef4444');
            if (! preg_match('/^#[0-9a-fA-F]{6}$/', $color)) {
                $color = '#ef4444';
            }

            $width = round(max(0.002, min(0.02, (float) ($shape['width'] ?? 0.005))), 4);

            if ($type === 'freehand') {
                $rawPoints = $shape['points'] ?? [];
                if (! is_array($rawPoints) || count($rawPoints) < 2) {
                    continue;
                }
                $points = [];
                foreach (array_slice($rawPoints, 0, 400) as $pt) {
                    if (is_array($pt) && count($pt) >= 2 && is_numeric($pt[0]) && is_numeric($pt[1])) {
                        $points[] = [$clamp($pt[0]), $clamp($pt[1])];
                    }
                }
                if (count($points) < 2) {
                    continue;
                }
                $cleanShapes[] = [
                    'type' => 'freehand',
                    'color' => strtolower($color),
                    'width' => $width,
                    'points' => $points,
                ];
            } else {
                if (! isset($shape['x1'], $shape['y1'], $shape['x2'], $shape['y2'])) {
                    continue;
                }
                $cleanShapes[] = [
                    'type' => $type,
                    'color' => strtolower($color),
                    'width' => $width,
                    'x1' => $clamp($shape['x1']),
                    'y1' => $clamp($shape['y1']),
                    'x2' => $clamp($shape['x2']),
                    'y2' => $clamp($shape['y2']),
                ];
            }
        }

        if (empty($cleanShapes)) {
            return null;
        }

        return ['shapes' => $cleanShapes];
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
