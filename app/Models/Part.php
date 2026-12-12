<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Part extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'sku',
        'brand',
        'price',
        'quantity',
        'description',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'quantity' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function translations()
    {
        return $this->hasMany(PartTranslation::class);
    }

    public function suppliers()
    {
        return $this->belongsToMany(Supplier::class, 'part_supplier')->withTimestamps();
    }

    public function translated(string $field, ?string $locale = null): ?string
    {
        $locale = $locale ?? request('lang', 'uk');

        $translation = $this->translations->firstWhere('locale', $locale);

        if ($translation && !empty($translation->{$field})) {
            return $translation->{$field};
        }

        return $this->{$field};
    }
}
