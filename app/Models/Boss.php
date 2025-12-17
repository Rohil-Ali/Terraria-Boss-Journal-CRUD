<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Boss extends Model
{

    public function users()
    {
        return $this->belongsToMany(User::class)->withPivot(['defeated', 'favourite', 'difficulty_rating', 'notes'])->withTimestamps();
    }

    public function weakness()
    {
        return $this->belongsTo(Weakness::class);
    }

    

    public const BIOMES = ['forest', 'desert', 'snow', 'jungle', 'corruption', 'crimson',
        'hallow', 'ocean', 'underground', 'cavern', 'mushroom',
        'underground-desert', 'underworld', 'dungeon', 'temple',
        'meteor', 'sky', 'event-bloodmoon', 'event-solar-eclipse',
        'event-pumpkin-moon', 'event-frost-moon', 'event-martian-madness',];    


    protected $fillable = [
        'boss_name',
        'biome',
        'boss_health',
        'weakness_id',
        'description',
    ];

}
