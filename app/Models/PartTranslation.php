<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PartTranslation extends Model
{
    protected $fillable = [
        'part_id',
        'locale',
        'name',
        'description',
    ];

    public function part()
    {
        return $this->belongsTo(Part::class);
    }
}
