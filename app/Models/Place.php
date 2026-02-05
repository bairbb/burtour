<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;


class Place extends Model
{
    protected $fillable = [
        'title', 'slug', 'district_id', 'description',
        'how_to_get', 'address', 'phone', 'website',
        'lat', 'lng', 'extra_data', 'is_published',
    ];

    public static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            $model->slug = Str::slug(Str::ascii($model->title, 'ru'));
        });
    }

    protected $casts = [
        'extra_data' => 'array',
        'is_published' => 'boolean',
    ];

    public function district()
    {
        return $this->belongsTo(District::class);
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class);
    }

    public function media()
    {
        return $this->morphMany(Medium::class, 'mediable')->orderBy('order');
    }
}
