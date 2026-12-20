<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Group;
use App\Models\Schedule;
use App\Models\GroupUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\StoreScheduleRequest;
use App\Http\Requests\UpdateScheduleRequest;

class ScheduleController extends Controller
{

    /**
     * Get the active (non-tentative) group IDs for the authenticated user.
     */
    private function activeGroupIds()
    {
        return GroupUser::where('user_id', '=', Auth::id())
            ->where('tentative', '<>', true)
            ->pluck('group_id');
    }

    public function getEvents()
    {
        $groupIDs = $this->activeGroupIds();

        if ($groupIDs->isEmpty()) {
            return response()->json([]);
        }

        $schedules = Schedule::whereIn('group_id', $groupIDs)->get();

        return response()->json($schedules);
    }

    public function deleteEvent($id)
    {
        $schedule = Schedule::whereIn('group_id', $this->activeGroupIds())->findOrFail($id);
        $schedule->delete();

        return response()->json(['message' => 'Event deleted successfully']);
    }

    public function update(Request $request, $id)
    {
        $schedule = Schedule::whereIn('group_id', $this->activeGroupIds())->findOrFail($id);
        $tz = config('app.timezone');

        if ($request->has('title')) {
            $validated = $request->validate([
                'title' => ['required', 'string', 'max:255'],
                'description' => ['nullable', 'string', 'max:2000'],
                'color' => ['nullable', 'string', 'max:20'],
                'start' => ['required', 'date'],
                'end' => ['nullable', 'date'],
            ]);

            $schedule->update([
                'title' => $validated['title'],
                'description' => $validated['description'] ?? null,
                'color' => $validated['color'] ?? $schedule->color,
                'start' => Carbon::parse($validated['start'], $tz)->timezone($tz),
                'end' => ! empty($validated['end']) ? Carbon::parse($validated['end'], $tz)->timezone($tz) : null,
            ]);

            return response()->json(['message' => 'Event updated successfully']);
        }

        $validated = $request->validate([
            'start_date' => ['required', 'date'],
            'end_date' => ['nullable', 'date'],
        ]);

        $schedule->update([
            'start' => Carbon::parse($validated['start_date'], $tz)->timezone($tz),
            'end' => ! empty($validated['end_date']) ? Carbon::parse($validated['end_date'], $tz)->timezone($tz) : null,
        ]);

        return response()->json(['message' => 'Event moved successfully']);
    }

    public function resize(Request $request, $id)
    {
        $schedule = Schedule::whereIn('group_id', $this->activeGroupIds())->findOrFail($id);
        $tz = config('app.timezone');

        $validated = $request->validate([
            'end_date' => ['required', 'date'],
        ]);

        $newEndDate = Carbon::parse($validated['end_date'], $tz)->timezone($tz);
        $schedule->update(['end' => $newEndDate]);

        return response()->json(['message' => 'Event resized successfully.']);
    }

    public function search(Request $request)
    {
        $searchKeywords = $request->input('title', '');

        $matchingEvents = Schedule::whereIn('group_id', $this->activeGroupIds())
            ->where('title', 'like', '%' . $searchKeywords . '%')
            ->get();

        return response()->json($matchingEvents);
    }

    public function add(Request $request)
    {
        $group_id = $request->input('group_id');
        return view('livewire.schedule.add', compact('group_id'));
    }

}
