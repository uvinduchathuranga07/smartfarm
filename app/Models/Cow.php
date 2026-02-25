<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cow extends Model
{
    protected $fillable = [
        'cow_id',
        'name',
        'breed',
        'lactation_month',
        'image_path',
          'birthdate',   
        'embedding',
    ];

     protected $hidden = [
        'embedding',
    ];

    public function feeds()
{
    return $this->hasMany(CowFeed::class);
}
}