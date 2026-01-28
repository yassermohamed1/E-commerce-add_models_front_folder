<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tags extends Model
{
    public $timestamps = false;
    public $fillable = ['name', 'slug'];
    public function product()
    {
        $this->belongsToMany(
            Product::class



        );
    }
}
