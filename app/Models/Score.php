<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Score extends Model
{
public function user()
}
public function game(){
    return $this->belongsTo(Games::class);
}
{
    return $this->belongsTo(User::class);

}
