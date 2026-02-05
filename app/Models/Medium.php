<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Medium extends Model
{
    protected $table = 'media';

    protected $fillable = ['file_path', 'type', 'mediable_id', 'mediable_type', 'order'];

    public function mediable()
    {
        return $this->morphTo();
    }
}
