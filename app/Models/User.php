<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{

    public function bosses()
    {
        return $this->belongsToMany(Boss::class)
            ->withPivot(['defeated', 'favourite', 'difficulty_rating', 'notes'])
            ->withTimestamps();
    }
    

      public function defeatedBossesCount(): int
    {
        return $this->bosses()->wherePivot('defeated', true)->count();
    }

    public function favouriteBosses(int $limit = 3)
    {
        return $this->bosses()->wherePivot('favourite', true)->limit($limit)->get();
    }
    
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
