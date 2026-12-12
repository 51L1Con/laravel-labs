<?php

namespace App\Queries;

use App\Models\Part;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class PartQuery
{
    public function build(Request $request): Builder
    {
        $query = Part::query()
            ->with(['translations', 'suppliers'])
            ->withCount('suppliers');

        if ($search = trim((string) $request->query('search'))) {
            $query->where(function (Builder $q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%")
                    ->orWhere('brand', 'like', "%{$search}%")
                    ->orWhereHas('suppliers', function (Builder $sq) use ($search) {
                        $sq->where('name', 'like', "%{$search}%");
                    });
            });
        }

        if ($supplierId = $request->query('supplier_id')) {
            $query->whereHas('suppliers', function (Builder $sq) use ($supplierId) {
                $sq->where('suppliers.id', $supplierId);
            });
        }

        $sort = $request->query('sort', 'latest');
        match ($sort) {
            'price_asc' => $query->orderBy('price', 'asc'),
            'price_desc' => $query->orderBy('price', 'desc'),
            'name_asc' => $query->orderBy('name', 'asc'),
            'suppliers_desc' => $query->orderBy('suppliers_count', 'desc'),
            'suppliers_asc' => $query->orderBy('suppliers_count', 'asc'),
            default => $query->latest(),
        };

        return $query;
    }
}
