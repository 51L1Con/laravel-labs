<?php

namespace App\Http\Controllers;

use App\Http\Requests\PartRequest;
use App\Models\Part;

class PartController extends Controller
{
    public function index()
    {
        $parts = Part::latest()->paginate(5);
        return view('parts.index', compact('parts'));
    }

    public function create()
    {
        return view('parts.create');
    }

    public function store(PartRequest $request)
    {
        Part::create($request->validated());
        return redirect()->route('parts.index')->with('success', 'Автозапчастину успішно додано!');
    }

    public function show(Part $part)
    {
        return view('parts.show', compact('part'));
    }

    public function edit(Part $part)
    {
        return view('parts.edit', compact('part'));
    }

    public function update(PartRequest $request, Part $part)
    {
        $part->update($request->validated());
        return redirect()->route('parts.index')->with('success', 'Дані автозапчастини оновлено!');
    }

    public function destroy(Part $part)
    {
        $part->delete();
        return redirect()->route('parts.index')->with('success', 'Автозапчастину видалено з каталогу!');
    }
}
