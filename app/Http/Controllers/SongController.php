<?php

namespace App\Http\Controllers;

use App\Models\Song;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Http\Requests\SongRequest;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class SongController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $songs = Song::paginate();

        return view('song.index', compact('songs'))
            ->with('i', ($request->input('page', 1) - 1) * $songs->perPage());
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $song = new Song();

        return view('song.create', compact('song'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(SongRequest $request): RedirectResponse
    {
        Song::create($request->validated());

        return Redirect::route('songs.index')
            ->with('success', 'Song created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id): View
    {
        $song = Song::find($id);

        return view('song.show', compact('song'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id): View
    {
        $song = Song::find($id);

        return view('song.edit', compact('song'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(SongRequest $request, Song $song): RedirectResponse
    {
        $song->update($request->validated());

        return Redirect::route('songs.index')
            ->with('success', 'Song updated successfully');
    }

    public function destroy($id): RedirectResponse
    {
        Song::find($id)->delete();

        return Redirect::route('songs.index')
            ->with('success', 'Song deleted successfully');
    }
}
