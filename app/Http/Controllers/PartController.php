<?php

namespace App\Http\Controllers;

use App\Http\Requests\PartRequest;
use App\Models\Part;
use App\Models\Supplier;
use App\Queries\PartQuery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PartController extends Controller
{
    public function index(Request $request, PartQuery $partQuery)
    {
        $lang = $request->query('lang', 'uk');
        $suppliers = Supplier::orderBy('name')->get();

        DB::enableQueryLog();

        $parts = $partQuery
            ->build($request)
            ->paginate(5)
            ->withQueryString();

        $queryCount = count(DB::getQueryLog());

        return view('parts.index', compact('parts', 'lang', 'suppliers', 'queryCount'));
    }

    public function create()
    {
        $suppliers = Supplier::orderBy('name')->get();
        return view('parts.create', compact('suppliers'));
    }

    public function store(PartRequest $request)
    {
        $part = Part::create($request->validated());
        $part->suppliers()->sync($request->input('suppliers', []));

        return redirect()->route('parts.index')->with('success', 'Автозапчастину успішно додано!');
    }

    public function show(Request $request, Part $part)
    {
        $lang = $request->query('lang', 'uk');
        $part->load(['translations', 'suppliers']);

        return view('parts.show', compact('part', 'lang'));
    }

    public function edit(Part $part)
    {
        $suppliers = Supplier::orderBy('name')->get();
        $selectedSuppliers = old('suppliers', $part->suppliers->pluck('id')->toArray());

        return view('parts.edit', compact('part', 'suppliers', 'selectedSuppliers'));
    }

    public function update(PartRequest $request, Part $part)
    {
        $part->update($request->validated());
        $part->suppliers()->sync($request->input('suppliers', []));

        return redirect()->route('parts.index')->with('success', 'Дані автозапчастини оновлено!');
    }

    public function destroy(Part $part)
    {
        $part->delete();
        return redirect()->route('parts.index')->with('success', 'Автозапчастину видалено з каталогу!');
    }
}
