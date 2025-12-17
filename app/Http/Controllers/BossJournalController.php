<?php

namespace App\Http\Controllers;

use App\Models\Boss;
use Illuminate\Http\Request;

class BossJournalController extends Controller
{
    public function storeOrUpdate(Request $request, Boss $boss)
    {
        $validated = $request->validate([
            'difficulty_rating' => [
                'nullable',
                'string',
                'in:Easy,Medium,Hard',
            ],
            'notes' => ['nullable', 'string', 'max:1000', 'regex:/^[A-Za-z0-9\s\'\-,.]+$/'],
        ],
        [
            // validation messages
            // Notes
            'notes.regex' => 'Notes may only contain letters, numbers, spaces, apostrophes, commas, hyphens, and periods.',
            'notes.max' => 'Notes cannot exceed 1000 characters.',

            
            // Difficulty Rating
            'difficulty_rating.in' => 'The selected difficulty rating is invalid.',
        ]);

        // handles unchecked checkboxes. if it doesnt exist in request, then it is created and set to false.
        $validated['defeated'] = $request->has('defeated');
        $validated['favourite'] = $request->has('favourite');

        auth()->user()->bosses()->syncWithoutDetaching([
            $boss->id => $validated
        ]);

        return redirect()
            ->route('bosses.index')
            ->with('success', 'Boss journal updated successfully.');


    }
}
