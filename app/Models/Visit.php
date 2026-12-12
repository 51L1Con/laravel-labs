<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Visit extends Model
{
    protected $table = 'tracker';

    protected $fillable = [
        'ip',
        'url',
        'method',
        'user_agent',
        'route_name',
        'part_id',
    ];

    public function part()
    {
        return $this->belongsTo(Part::class);
    }
}
