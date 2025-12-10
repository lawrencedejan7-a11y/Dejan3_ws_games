<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'username',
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

    public function getRoutekeyName()
    {
        return 'username';
    }

    public function games()
    {
        return $this->hasMany(Post::class,'author_id');
    }

    // score achived by users
    public function scores()
    {
        return $this->hasMany(Score::class);
    }
    // games played by user
    public function playedGames()
    {
        return $this->belongsToMany(Games::class, 'scores')
        ->withPivot('id','score', 'timestamp')
        ->whereIn('scores.id', function ($query) {
            $query->selectRaw('MAX(id)')
                ->from('scores')
                ->where('user_id', $this->id)
                ->groupBy('game_id');
         }); 
        }
    }
