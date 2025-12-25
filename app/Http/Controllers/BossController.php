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
       
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100', 'regex:/^[A-Za-z\s]+$/'],
            'status' => ['nullable', 'in:all,defeated,undefeated'],
            'favourite' => ['nullable', 'boolean'],
            'difficulty' => ['nullable', 'in:easy,medium,hard'],
        ], [
            'search.regex' => 'The search term must contain only letters and spaces.',
            'search.max' => 'The search term cannot exceed 100 characters.'
        ]);

        $bosses = $this->getBossesWithJournal($filters);

        return view('bosses.index', [
            'bosses' => $bosses,
            'filters' => $filters,
        ]);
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
        return redirect('/bosses')->with('Success', 'Boss added to catalogue');
    }

    public function show(Boss $boss)
    {
        $boss->load(['weakness', 'users' => function ($query) {
            $query->where('users.id', auth()->id());
        }]);

        return view('bosses.show', compact('boss'));
    }

    public function edit(Boss $boss)
    {
        return view('bosses.edit', ['boss' => $boss, 'weaknesses' => Weakness::all()]);
    }

    function update(Request $request, Boss $boss)
    {
        $validatedData = $this->validateBossData($request);
        $boss->update($validatedData);
        return redirect('/bosses/' . $boss->id)->with('Success', 'Boss updated successfully!');
    }

    function delete(Boss $boss)
    {
        $boss->delete();
        return redirect('/bosses')->with('Success', 'Boss deleted successfully!');
    }

    // ===================================================
    // HELPER FUNCTIONS
    // ===================================================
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
            'description' => ['nullable', 'string', 'max:1000', 'regex:/^[A-Za-z0-9\s\'\-,.]+$/'],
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

            // Description
            'description.regex' => 'Notes may only contain letters, numbers, spaces, apostrophes, commas, hyphens, and periods.',
            'description.max' => 'Notes cannot exceed 1000 characters.',
        ]);

        return $validatedData;
    }

    // adds validated data to boss model
    private function addDataToBoss($boss, $validatedData)
    {
        $boss->boss_name = $validatedData['boss_name'];
        $boss->biome = $validatedData['biome'];
        $boss->boss_health = $validatedData['boss_health'];
        $boss->weakness_id = $validatedData['weakness_id'] ?? null;
        $boss->description = $validatedData['description'] ?? null;
        $boss->save();
    }
 
    // gets the bosses and paginates them. 
   private function getBossesWithJournal(array $filters)
    {
        $perPage = 6;

        $query = Boss::query()
            ->with('weakness')
            ->with(['users' => function ($q) {
                $q->where('users.id', auth()->id());
            }])
            ->orderBy('boss_name');

        // search
        if (!empty($filters['search'])) {
            $query->where('boss_name', 'like', '%' . $filters['search'] . '%');
        }

        // status filter
        if (!empty($filters['status']) && $filters['status'] !== 'all') {

            // chceking for defeated bosses
            if ($filters['status'] === 'defeated') {
                $query->whereHas('users', function ($q) {
                    $q->where('users.id', auth()->id())
                    ->where('boss_user.defeated', true);
                });
            }

            // checking for undefeated bosses
            if ($filters['status'] === 'undefeated') {
                $query->where(function ($q) {
                    $q->whereDoesntHave('users', function ($uq) {
                        $uq->where('users.id', auth()->id());
                    })
                    ->orWhereHas('users', function ($uq) {
                        $uq->where('users.id', auth()->id())
                        ->where('boss_user.defeated', false);
                    });
                });
            }
        }

        // difficulty filter
        if (!empty($filters['difficulty'])) {
            $query->whereHas('users', function ($q) use ($filters) {
                $q->where('users.id', auth()->id())
                ->where('boss_user.difficulty_rating', $filters['difficulty']);
            });
        }

        // favourite filter
        if (!empty($filters['favourite'])) {
            $query->whereHas('users', function ($q) {
                $q->where('users.id', auth()->id())
                ->where('boss_user.favourite', true);
            });
        }

        return $query
            ->paginate($perPage)
            ->appends($filters);
    }



}