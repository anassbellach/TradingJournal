<?php

// app/Http/Controllers/DiaryEntryController.php - Updated with user filtering
namespace App\Http\Controllers;

use App\Models\DiaryEntry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class DiaryEntryController extends Controller
{
    /**
     * Display a listing of the diary entries for the authenticated user.
     */
    public function index(Request $request)
    {
        $query = Auth::user()->diaryEntries()->orderBy('entry_date', 'desc');

        if ($request->has('tag')) {
            $query->whereJsonContains('tags', $request->tag);
        }

        if ($request->has('from_date') && $request->has('to_date')) {
            $query->whereBetween('entry_date', [$request->from_date, $request->to_date]);
        }

        $entries = $query->paginate(15)->withQueryString();

        $stats = [
            'total_entries' => Auth::user()->diaryEntries()->count(),
            'entries_by_month' => Auth::user()->diaryEntries()
                ->selectRaw('MONTH(entry_date) as month, COUNT(*) as count')
                ->groupBy('month')
                ->orderBy('month')
                ->get(),
            'mood_average' => Auth::user()->diaryEntries()
                ->whereNotNull('mood_rating')
                ->avg('mood_rating'),
            'common_tags' => Auth::user()->diaryEntries()
                ->whereNotNull('tags')
                ->get()
                ->flatMap(fn($entry) => $entry->tags)
                ->countBy()
                ->sortDesc()
                ->take(5),
        ];

        return Inertia::render('Diary/Index', [
            'entries' => $entries,
            'filters' => $request->only(['tag', 'from_date', 'to_date']),
            'stats' => $stats
        ]);
    }

    /**
     * Store a newly created diary entry for the authenticated user.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'entry_date' => 'required|date',
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'mood_rating' => 'nullable|integer|min:1|max:10',
            'market_conditions' => 'nullable|array',
            'tags' => 'nullable|array',
            'related_trades' => 'nullable|array',
            'key_lessons' => 'nullable|array',
        ]);

        $screenshots = [];
        if ($request->hasFile('screenshots')) {
            foreach ($request->file('screenshots') as $file) {
                $path = $file->store('diary-screenshots', 'public');
                $screenshots[] = $path;
            }
        }

        Auth::user()->diaryEntries()->create(array_merge($validated, [
            'screenshots' => $screenshots,
        ]));

        return redirect()->route('diary.index')
            ->with('success', 'Diary entry created.');
    }

    /**
     * Display the specified diary entry (only if it belongs to the authenticated user).
     */
    public function show(DiaryEntry $diaryEntry)
    {
        // Ensure the diary entry belongs to the authenticated user
        if ($diaryEntry->user_id !== Auth::id()) {
            abort(403);
        }

        return Inertia::render('Diary/Show', [
            'entry' => $diaryEntry,
        ]);
    }

    /**
     * Update the specified diary entry (only if it belongs to the authenticated user).
     */
    public function update(Request $request, DiaryEntry $diaryEntry)
    {
        // Ensure the diary entry belongs to the authenticated user
        if ($diaryEntry->user_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'entry_date' => 'sometimes|date',
            'title' => 'sometimes|string|max:255',
            'content' => 'sometimes|string',
            'mood_rating' => 'nullable|integer|min:1|max:10',
            'market_conditions' => 'nullable|array',
            'tags' => 'nullable|array',
            'related_trades' => 'nullable|array',
            'key_lessons' => 'nullable|array',
        ]);

        $screenshots = $diaryEntry->screenshots ?? [];

        if ($request->hasFile('screenshots')) {
            foreach ($request->file('screenshots') as $file) {
                $path = $file->store('diary-screenshots', 'public');
                $screenshots[] = $path;
            }
            $validated['screenshots'] = $screenshots;
        }

        if ($request->has('remove_screenshots')) {
            foreach ($request->remove_screenshots as $path) {
                if (in_array($path, $screenshots)) {
                    Storage::disk('public')->delete($path);
                    $screenshots = array_diff($screenshots, [$path]);
                }
            }
            $validated['screenshots'] = array_values($screenshots);
        }

        $diaryEntry->update($validated);

        return redirect()->back()->with('success', 'Diary entry updated.');
    }

    /**
     * Remove the specified diary entry (only if it belongs to the authenticated user).
     */
    public function destroy(DiaryEntry $diaryEntry)
    {
        // Ensure the diary entry belongs to the authenticated user
        if ($diaryEntry->user_id !== Auth::id()) {
            abort(403);
        }

        if (!empty($diaryEntry->screenshots)) {
            foreach ($diaryEntry->screenshots as $path) {
                Storage::disk('public')->delete($path);
            }
        }

        $diaryEntry->delete();

        return redirect()->back()->with('success', 'Diary entry deleted.');
    }

    /**
     * Get summary statistics for diary entries for the authenticated user.
     */
    public function stats()
    {
        $stats = [
            'total_entries' => Auth::user()->diaryEntries()->count(),
            'entries_by_month' => Auth::user()->diaryEntries()
                ->selectRaw('MONTH(entry_date) as month, COUNT(*) as count')
                ->groupBy('month')
                ->orderBy('month')
                ->get(),
            'mood_average' => Auth::user()->diaryEntries()
                ->whereNotNull('mood_rating')
                ->avg('mood_rating'),
            'common_tags' => Auth::user()->diaryEntries()
                ->whereNotNull('tags')
                ->get()
                ->flatMap(fn($entry) => $entry->tags)
                ->countBy()
                ->sortDesc()
                ->take(5),
        ];

        return Inertia::render('Diary/Stats', [
            'stats' => $stats,
        ]);
    }
}
