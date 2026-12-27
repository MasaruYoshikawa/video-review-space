<?php

namespace App\Http\Controllers;

use App\Http\Requests\DemoRequest;
use App\Models\Comment;
use App\Models\Demo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class DemoController extends Controller
{
    private const OPEN_RANGE_CHUNK_BYTES = 2097152; // 2 MB per open-ended Range response for IIS/FastCGI compatibility

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $demos = Demo::with('song')->paginate();

        return view('demo.index', compact('demos'))
            ->with('i', ($request->input('page', 1) - 1) * $demos->perPage());
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $demo = new Demo();

        return view('demo.create', compact('demo'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(DemoRequest $request): RedirectResponse
    {
        Demo::create($request->validated());

        return Redirect::route('demos.index')
            ->with('success', 'Demo created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id): View
    {
        $demo = Demo::find($id);

        return view('demo.show', compact('demo'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id): View
    {
        $demo = Demo::find($id);

        return view('demo.edit', compact('demo'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(DemoRequest $request, Demo $demo): RedirectResponse
    {
        $demo->update($request->validated());

        return Redirect::route('demos.index')
            ->with('success', 'Demo updated successfully');
    }

    public function destroy($id): RedirectResponse
    {
        Demo::find($id)->delete();

        return Redirect::route('demos.index')
            ->with('success', 'Demo deleted successfully');
    }

    /**
     * Stream a private cut media file (or browser-safe preview) with bounded Range support,
     * or redirect to a short-lived signed URL when stored on R2/S3.
     */
    public function play(Request $request, Demo $demo)
    {
        $this->disableDebugbar();

        $userId = Auth::id();
        $canPlay = $demo->user_id === $userId || ($demo->song && $demo->song->isAccessibleBy($userId));

        abort_unless($canPlay, 403);

        $diskName = $demo->diskName();
        $path = $demo->playbackPath($request->boolean('original'));
        abort_unless($path && Storage::disk($diskName)->exists($path), 404);

        $mimeType = $demo->mimeTypeForPath($path);

        if ($demo->isCloudDisk()) {
            return redirect()->away(Storage::disk($diskName)->temporaryUrl(
                $path,
                now()->addMinutes(30),
                ['ResponseContentType' => $mimeType]
            ));
        }

        $fullPath = Storage::disk($diskName)->path($path);
        $fileSize = filesize($fullPath);
        abort_if($fileSize === false, 404);

        $rangeHeader = $request->headers->get('Range');
        if ($fileSize > 0 && $rangeHeader && preg_match('/^bytes=(\d*)-(\d*)$/i', trim($rangeHeader), $matches)) {
            $rawStart = $matches[1];
            $rawEnd = $matches[2];

            if ($rawStart !== '' || $rawEnd !== '') {
                if ($rawStart === '') {
                    $suffixLength = (int) $rawEnd;
                    $start = max(0, $fileSize - $suffixLength);
                    $end = $fileSize - 1;
                } else {
                    $start = (int) $rawStart;
                    $end = $rawEnd === ''
                        ? min($start + self::OPEN_RANGE_CHUNK_BYTES - 1, $fileSize - 1)
                        : min((int) $rawEnd, $fileSize - 1);
                }

                if ($start < 0 || $start > $end || $start >= $fileSize) {
                    return response('', 416, [
                        'Content-Range' => "bytes */{$fileSize}",
                    ]);
                }

                $length = $end - $start + 1;

                return response()->stream(function () use ($fullPath, $start, $length) {
                    $this->streamFileSlice($fullPath, $start, $length);
                }, 206, [
                    'Content-Type' => $mimeType,
                    'Accept-Ranges' => 'bytes',
                    'Content-Length' => (string) $length,
                    'Content-Range' => "bytes {$start}-{$end}/{$fileSize}",
                    'Cache-Control' => 'private, max-age=3600',
                ]);
            }
        }

        if ($fileSize <= self::OPEN_RANGE_CHUNK_BYTES) {
            return response()->file($fullPath, [
                'Content-Type' => $mimeType,
                'Accept-Ranges' => 'bytes',
            ]);
        }

        return response()->stream(function () use ($fullPath, $fileSize) {
            $this->streamFileSlice($fullPath, 0, $fileSize);
        }, 200, [
            'Content-Type' => $mimeType,
            'Accept-Ranges' => 'bytes',
            'Content-Length' => (string) $fileSize,
            'Cache-Control' => 'private, max-age=3600',
        ]);
    }

    /**
     * Serve or redirect to a cut's generated video poster thumbnail.
     */
    public function thumbnail(Demo $demo)
    {
        $this->disableDebugbar();

        $userId = Auth::id();
        $canView = $demo->user_id === $userId || ($demo->song && $demo->song->isAccessibleBy($userId));

        abort_unless($canView, 403);

        $diskName = $demo->diskName();
        abort_unless($demo->thumbnail_path && Storage::disk($diskName)->exists($demo->thumbnail_path), 404);

        if ($demo->isCloudDisk()) {
            return redirect()->away(Storage::disk($diskName)->temporaryUrl(
                $demo->thumbnail_path,
                now()->addMinutes(30),
                ['ResponseContentType' => 'image/jpeg']
            ));
        }

        return response()->file(Storage::disk($diskName)->path($demo->thumbnail_path), [
            'Content-Type' => 'image/jpeg',
            'Cache-Control' => 'private, max-age=3600',
        ]);
    }

    /**
     * Export timecoded review notes (and optionally completed AI suggestions) as
     * Premiere Pro Marker CSV or DaVinci Resolve EDL markers.
     */
    public function exportMarkers(Request $request, Demo $demo)
    {
        $userId = Auth::id();
        $canView = $demo->user_id === $userId || ($demo->song && $demo->song->isAccessibleBy($userId));
        abort_unless($canView, 403);

        $format = strtolower((string) $request->query('format', 'premiere'));
        if (! in_array($format, ['premiere', 'davinci'], true)) {
            $format = 'premiere';
        }

        $includeResolved = $request->boolean('include_resolved', true);

        $commentsQuery = Comment::with('user')
            ->where('demo_id', $demo->id);

        if (! $includeResolved) {
            $commentsQuery->whereNull('resolved_at');
        }

        $comments = $commentsQuery
            ->orderByRaw('COALESCE(timestamp_seconds, 0) ASC')
            ->orderBy('created_at')
            ->get();

        $markers = [];
        foreach ($comments as $comment) {
            $sec = max(0, (int) ($comment->timestamp_seconds ?? 0));
            $author = $comment->user?->name ?: 'Reviewer';
            $statusPrefix = $comment->isResolved() ? '[Resolved] ' : '';
            $cleanText = preg_replace('/\s+/u', ' ', trim($comment->comment)) ?: '';
            $markers[] = [
                'seconds' => $sec,
                'name' => $statusPrefix . $author,
                'description' => $cleanText,
                'resolved' => $comment->isResolved(),
            ];
        }

        $slug = Str::slug($demo->demo_name ?: 'cut-' . $demo->id) ?: ('cut-' . $demo->id);

        if ($format === 'davinci') {
            $edl = $this->buildDavinciEdl($demo->demo_name ?: $slug, $markers);

            return response($edl, 200, [
                'Content-Type' => 'text/plain; charset=UTF-8',
                'Content-Disposition' => 'attachment; filename="' . $slug . '-markers-davinci.edl"',
                'Cache-Control' => 'no-store',
            ]);
        }

        $csv = $this->buildPremiereCsv($markers);

        return response($csv, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $slug . '-markers-premiere.csv"',
            'Cache-Control' => 'no-store',
        ]);
    }

    /**
     * @param  list<array{seconds: int, name: string, description: string, resolved: bool}>  $markers
     */
    private function buildPremiereCsv(array $markers): string
    {
        $handle = fopen('php://temp', 'r+');
        // UTF-8 BOM for reliable Japanese text import in Premiere Pro & Excel
        fwrite($handle, "\xEF\xBB\xBF");
        fputcsv($handle, ['Marker Name', 'Description', 'In', 'Out', 'Duration', 'Marker Type']);

        foreach ($markers as $m) {
            $tc = $this->formatSmpteTimecode($m['seconds']);
            fputcsv($handle, [
                $m['name'],
                $m['description'],
                $tc,
                $tc,
                '00:00:00:00',
                'Comment',
            ]);
        }

        rewind($handle);
        $csv = stream_get_contents($handle) ?: '';
        fclose($handle);

        return $csv;
    }

    /**
     * @param  list<array{seconds: int, name: string, description: string, resolved: bool}>  $markers
     */
    private function buildDavinciEdl(string $title, array $markers): string
    {
        $safeTitle = preg_replace('/[\r\n]+/', ' ', trim($title)) ?: 'VideoReviewSpace';
        $lines = [
            "TITLE: {$safeTitle}",
            'FCM: NON-DROP FRAME',
            '',
        ];

        foreach ($markers as $idx => $m) {
            $num = sprintf('%03d', $idx + 1);
            $tcIn = $this->formatSmpteTimecode($m['seconds'], 0);
            $tcOut = $this->formatSmpteTimecode($m['seconds'], 1);
            $color = $m['resolved'] ? 'ResolveColorGreen' : 'ResolveColorRed';
            $note = str_replace(['|', "\r", "\n"], ['/', ' ', ' '], $m['name'] . ': ' . $m['description']);

            $lines[] = "{$num}  001      V     C        {$tcIn} {$tcOut} {$tcIn} {$tcOut}";
            $lines[] = "|C:{$color} |M:{$note} |D:1";
            $lines[] = '';
        }

        return implode("\r\n", $lines);
    }

    private function formatSmpteTimecode(int $seconds, int $frames = 0): string
    {
        $hours = intdiv($seconds, 3600);
        $minutes = intdiv($seconds % 3600, 60);
        $secs = $seconds % 60;

        return sprintf('%02d:%02d:%02d:%02d', $hours, $minutes, $secs, $frames);
    }

    private function streamFileSlice(string $fullPath, int $start, int $length): void
    {
        @set_time_limit(0);
        while (ob_get_level() > 0) {
            @ob_end_clean();
        }

        $handle = fopen($fullPath, 'rb');
        if (! is_resource($handle)) {
            return;
        }

        try {
            if ($start > 0) {
                fseek($handle, $start);
            }

            $remaining = $length;
            while ($remaining > 0 && ! feof($handle)) {
                if (connection_aborted()) {
                    break;
                }

                $readSize = min(65536, $remaining);
                $buffer = fread($handle, $readSize);
                if ($buffer === false || $buffer === '') {
                    break;
                }

                echo $buffer;
                flush();
                $remaining -= strlen($buffer);
            }
        } finally {
            fclose($handle);
        }
    }

    private function disableDebugbar(): void
    {
        if (app()->bound('debugbar')) {
            app('debugbar')->disable();
        }
    }
}
