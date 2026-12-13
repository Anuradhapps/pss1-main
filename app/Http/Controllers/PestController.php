<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\Surveillance\StorePestRequest;
use App\Models\Pest;

class PestController extends Controller
{
    public function index()
    {
        $this->authorize('viewAny', Pest::class);
        $pests = Pest::latest()->get();

        return view('pest.index', ['pests' => $pests]);
    }

    public function create()
    {
        $this->authorize('create', Pest::class);

        return view('pest.create');
    }

    public function store(StorePestRequest $request)
    {
        $this->authorize('create', Pest::class);
        Pest::create($request->validated());

        return redirect()->route('pest.index')->with('success', 'Pest created successfully.');
    }

    public function show($id)
    {
        //
    }

    public function edit($id)
    {
        $pest = Pest::findOrFail($id);
        $this->authorize('update', $pest);

        return view('pest.edit', ['pest' => $pest]);
    }

    public function update(StorePestRequest $request, $id)
    {
        $pest = Pest::findOrFail($id);
        $this->authorize('update', $pest);
        $pest->update($request->validated());

        return redirect()->route('pest.index')->with('success', 'Pest updated successfully.');
    }

    public function destroy($id)
    {
        $pest = Pest::findOrFail($id);
        $this->authorize('delete', $pest);
        $pest->delete();

        return redirect()->route('pest.index')->with('success', 'Pest deleted successfully.');
    }
}