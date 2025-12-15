<?php

namespace App\Http\Controllers;

use App\Models\Boss;
use Illuminate\Http\Request;
use App\Models\Weakness;
use Illuminate\Validation\Rule;

class BossController extends Controller
{
    function index(Request $request)
    {
        // validation for search input
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100', 'regex:/^[A-Za-z\s]+$/'],
            'status' => ['nullable', 'in:all,defeated,undefeated'],
            'favourite' => ['nullable', 'boolean'],
            'difficulty' => ['nullable', 'in:easy,medium,hard'],
        ], [
            'search.regex' => 'The search term must contain only letters and spaces.',
            'search.max' => 'The search term cannot exceed 100 characters.'
        ]);

        // $search = $validated['search'] ?? null;
        return view('bosses.index', ['bosses' => $this->getBosses($validated), 'filters' => $validated]);
    }

    function create()
    {
        return view('bosses.create', ['weaknesses' => Weakness::all()]);
    }

    function store(Request $request)
    {
        // validating inputted data from form
        $validatedData = $this->validateBossData($request);
        $boss = new Boss();
        $this->addDataToBoss($boss, $validatedData);
        return redirect('/bosses')->with('Success', 'Boss added to your journal successfully!');
    }

    function show($id)
    {
        $boss = auth()->user()->bosses()->findOrFail($id);
        return view('bosses.show', ['boss' => $boss]);
    }

    function edit($id)
    {
        $boss = auth()->user()->bosses()->findOrFail($id);
        return view('bosses.edit', ['boss' => $boss, 'weaknesses' => Weakness::all()]);
    }

    function update(Request $request, $id)
    {
        $validatedData = $this->validateBossData($request);
        $boss = auth()->user()->bosses()->findOrFail($id);
        $this->addDataToBoss($boss, $validatedData);

        return redirect('/bosses/' . $boss->id)->with('Success', 'Boss updated successfully!');
    }

    function delete($id)
    {
        $boss = auth()->user()->bosses()->findOrFail($id);
        $boss->delete();
        return redirect('/bosses')->with('Success', 'Boss deleted successfully!');
    }

    // ===================================================
    // HELPER FUNCTIONS
    // ===================================================
    // validation function for boss input data
    private function validateBossData(Request $request)
    {
        $validatedData = $request->validate([
            'boss_name' => ['required', 'string', 'max:100', 'regex:/^[A-Za-z\s]+$/'],
            'biome' => [
                'required',
                'string',
                Rule::in(Boss::BIOMES),
            ],
            'boss_health' => ['required', 'integer', 'min:1', 'max:1000000'],
            'weakness_id' => ['nullable', 'exists:weaknesses,id'],            
            'notes' => ['nullable', 'string', 'max:1000', 'regex:/^[A-Za-z0-9\s\'\-,.]+$/'],
            'difficulty_rating' => [
                'required',
                'string',
                Rule::in(Boss::DIFFICULTY_RATINGS),
            ],
            'defeated' => ['nullable', 'boolean'],
            'favourite' => ['nullable', 'boolean']
        ], [
            // Validation messages
            // Boss Name
            'boss_name.required' => 'Please enter a boss name.',
            'boss_name.regex' => 'The boss name must contain only letters and spaces.',
            'boss_name.max' => 'The boss name cannot exceed 100 characters.',

            // Biome
            'biome.required' => 'Please select a biome.',
            'biome.in' => 'The selected biome is invalid.',

            // Boss Health
            'boss_health.required' => 'Please enter the boss’s health value.',
            'boss_health.integer' => 'The boss health must be a whole number.',
            'boss_health.min' => 'The boss health must be at least 1.',
            'boss_health.max' => 'The boss health cannot exceed 1,000,000.',

            // Weakness
            'weakness_id.exists' => 'The selected weakness is invalid.',

            // Notes
            'notes.regex' => 'Notes may only contain letters, numbers, spaces, apostrophes, commas, hyphens, and periods.',
            'notes.max' => 'Notes cannot exceed 1000 characters.',

            // Difficulty Rating
            'difficulty_rating.required' => 'Please select a difficulty rating.',
            'difficulty_rating.in' => 'The selected difficulty rating is invalid.',
        ]);

        // handles unchecked checkboxes. if it doesnt exist in request, then it is created and set to false.
        $validatedData['defeated'] = $request->has('defeated');
        $validatedData['favourite'] = $request->has('favourite');

        return $validatedData;
    }

    // adds validated data to boss model
    private function addDataToBoss($boss, $validatedData)
    {
        $boss->boss_name = $validatedData['boss_name'];
        $boss->biome = $validatedData['biome'];
        $boss->boss_health = $validatedData['boss_health'];
        $boss->weakness_id = $validatedData['weakness_id'] ?? null;
        $boss->notes = $validatedData['notes'] ?? null;
        $boss->difficulty_rating = $validatedData['difficulty_rating'];
        $boss->defeated = $validatedData['defeated'];
        $boss->favourite = $validatedData['favourite'];
        if (!$boss->exists) {
            $boss->user_id = auth()->id();
        }
        $boss->save();
    }
 
    // gets the bosses and paginates them. 
    private function getBosses(array $filters)
    {
        // pagination settings
        $perPage = 7;

        $query = auth()->user()
        ->bosses()
        ->orderBy('boss_name', 'asc');

        // Search filter
        if (!empty($filters['search'])) {
            $query->search($filters['search']);
        }

        // Defeated filter
        if (!empty($filters['status']) && $filters['status'] !== 'all') {
            $query->where('defeated', $filters['status'] === 'defeated');
        }

        // Favourite filter
        if (isset($filters['favourite'])) {
            $query->where('favourite', true);
        }

        // Difficulty filter
        if (!empty($filters['difficulty'])) {
            $query->where('difficulty_rating', $filters['difficulty']);
        }

        return $query
            ->paginate($perPage)
            ->appends($filters);
    }
}
