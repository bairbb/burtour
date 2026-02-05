<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class District extends Model
{
    protected $fillable = ['name', 'slug', 'lat', 'lng', 'map_zoom'];

    public static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            $model->slug = Str::slug(Str::ascii($model->name, 'ru'));
        });
    }

    public function places()
    {
        return $this->hasMany(Place::class);
    }

    public function media()
    {
        return $this->morphMany(Medium::class, 'mediable');
    }
}
