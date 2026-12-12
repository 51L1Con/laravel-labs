<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    protected $fillable = [
        'name',
        'city',
        'phone',
    ];

    public function parts()
    {
        return $this->belongsToMany(Part::class, 'part_supplier')->withTimestamps();
    }
}
