<?php

namespace App\Http\Controllers;

use App\Models\Demo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Http\Requests\DemoRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class DemoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {

        // $demos = Demo::paginate();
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
     * Stream a private cut media file (or browser-safe preview) with Range support,
     * or redirect to a short-lived signed URL when stored on R2/S3.
     */
    public function play(Request $request, Demo $demo)
    {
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

        return response()->file($fullPath, [
            'Content-Type' => $mimeType,
            'Accept-Ranges' => 'bytes',
        ]);
    }

    /**
     * Serve or redirect to a cut's generated video poster thumbnail.
     */
    public function thumbnail(Demo $demo)
    {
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
}
