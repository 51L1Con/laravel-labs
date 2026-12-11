<?php

namespace App\Http\Controllers;

use App\Http\Requests\PartRequest;
use App\Models\Part;
use Illuminate\Http\Request;

class PartController extends Controller
{
    public function index(Request $request)
    {
        $lang = $request->query('lang', 'uk');
        $parts = Part::with('translations')->latest()->paginate(15)->withQueryString();

        return view('parts.index', compact('parts', 'lang'));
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

    public function show(Request $request, Part $part)
    {
        $lang = $request->query('lang', 'uk');
        $part->load('translations');

        return view('parts.show', compact('part', 'lang'));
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
