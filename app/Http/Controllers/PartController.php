<?php

namespace App\Http\Controllers;

use App\Http\Requests\PartRequest;
use App\Models\Part;
use App\Models\Supplier;
use App\Queries\PartQuery;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PartController extends Controller
{
    use AuthorizesRequests;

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
        $this->authorize('create', Part::class);

        $suppliers = Supplier::orderBy('name')->get();
        return view('parts.create', compact('suppliers'));
    }

    public function store(PartRequest $request)
    {
        $this->authorize('create', Part::class);

        $data = $request->validated();
        $data['user_id'] = $request->user()->id;

        $part = Part::create($data);
        $part->suppliers()->sync($request->input('suppliers', []));

        return redirect()->route('parts.index')->with('success', 'Автозапчастину успішно додано!');
    }

    public function show(Request $request, Part $part)
    {
        $lang = $request->query('lang', 'uk');
        $part->load(['translations', 'suppliers', 'user']);

        return view('parts.show', compact('part', 'lang'));
    }

    public function edit(Part $part)
    {
        $this->authorize('update', $part);

        $suppliers = Supplier::orderBy('name')->get();
        $selectedSuppliers = old('suppliers', $part->suppliers->pluck('id')->toArray());

        return view('parts.edit', compact('part', 'suppliers', 'selectedSuppliers'));
    }

    public function update(PartRequest $request, Part $part)
    {
        $this->authorize('update', $part);

        $part->update($request->validated());
        $part->suppliers()->sync($request->input('suppliers', []));

        return redirect()->route('parts.index')->with('success', 'Дані автозапчастини оновлено!');
    }

    public function destroy(Part $part)
    {
        $this->authorize('delete', $part);

        $part->delete();
        return redirect()->route('parts.index')->with('success', 'Автозапчастину видалено з каталогу!');
    }
}
