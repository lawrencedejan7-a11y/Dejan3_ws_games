<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Game extends Model
{  
    use SoftDeletes;

    protected $fillable = [
        'title',
        'slug',
        'description',
    ];

    public function getRouteKeyName()
    {
        return 'slug';
    }

    public function author()
    {
        return $this->belongsTo(User::class,'author_id');
    }

    public function scores()
    {
        return $this->hasMany(Score::class);
    }
    
    public function topScores()
    {
        return $this->scores()->orderByDesc('score')
        ->limit(10);
    }
}