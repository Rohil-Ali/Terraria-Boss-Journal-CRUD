<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Boss extends Model
{

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function weakness()
    {
        return $this->belongsTo(Weakness::class);
    }

    public function scopeSearch($query, $term)
    {
    if ($term) {
        return $query->where('boss_name', 'like', "%$term%");
    }
    return $query;
    }

    public const BIOMES = ['forest', 'desert', 'snow', 'jungle', 'corruption', 'crimson',
        'hallow', 'ocean', 'underground', 'cavern', 'mushroom',
        'underground-desert', 'underworld', 'dungeon', 'temple',
        'meteor', 'sky', 'event-bloodmoon', 'event-solar-eclipse',
        'event-pumpkin-moon', 'event-frost-moon', 'event-martian-madness',];    

    public const DIFFICULTY_RATINGS = ['easy', 'medium', 'hard'];

}
