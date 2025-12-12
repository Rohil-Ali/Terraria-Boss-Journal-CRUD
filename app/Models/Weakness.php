<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Weakness extends Model
{
    public function bosses()
    {
        return $this->hasMany(Boss::class);
    }
}
