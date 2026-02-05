<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{
    protected $fillable = ['name', 'slug', 'icon', 'color'];

    public function places()
    {
        return $this->belongsToMany(Place::class);
    }
}
