<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Pest;
use Illuminate\Http\Request;

class PestController extends Controller
{
    public function index()
    {
        $pests = Pest::latest()->get();
        return view('pest.index', ['pests' => $pests]);
    }

    public function create()
    {
        return view('pest.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255'
        ]);

        Pest::create($validated);
        return redirect()->route('pest.index')->with('success', 'Pest created successfully.');
    }

    public function show($id)
    {
        //
    }

    public function edit($id)
    {
        $pest = Pest::findOrFail($id);
        return view('pest.edit', ['pest' => $pest]);
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255'
        ]);
        $pest = Pest::findOrFail($id);
        $pest->update($validated);
        return redirect()->route('pest.index')->with('success', 'Pest updated successfully.');
    }

    public function destroy($id)
    {
       Pest::findOrFail($id)->delete();
       return redirect()->route('pest.index')->with('success', 'Pest deleted successfully.');
    }
}