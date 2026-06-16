<?php

namespace App\Http\Controllers;

use App\Models\Tree;
use Illuminate\Http\Request;

class TreeController extends Controller
{
    /**
     * Display a listing of the trees.
     */
    public function index()
    {
        $trees = Tree::all();
        return view('trees.index', compact('trees'));
    }

    /**
     * Show the form for creating a new tree.
     */
    public function create()
    {
        return view('trees.create');
    }

    /**
     * Store a newly created tree in the database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'species' => 'required|string|max:255',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'description' => 'nullable|string',
            'status' => 'nullable|string',
            'health_status' => 'nullable|string',
            'age' => 'nullable|integer',
            'height' => 'nullable|numeric',
        ]);

        Tree::create($request->all());

        return redirect()->route('trees.index')->with('success', 'Tree added successfully!');
    }

    /**
     * Display the specified tree.
     */
    public function show(Tree $tree)
    {
        return view('trees.show', compact('tree'));
    }

    /**
     * Show the form for editing the specified tree.
     */
    public function edit(Tree $tree)
    {
        return view('trees.edit', compact('tree'));
    }

    /**
     * Update the specified tree in the database.
     */
    public function update(Request $request, Tree $tree)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'species' => 'required|string|max:255',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'description' => 'nullable|string',
            'status' => 'nullable|string',
            'health_status' => 'nullable|string',
            'age' => 'nullable|integer',
            'height' => 'nullable|numeric',
        ]);

        $tree->update($request->all());

        return redirect()->route('trees.index')->with('success', 'Tree updated successfully!');
    }

    /**
     * Remove the specified tree from the database.
     */
    public function destroy(Tree $tree)
    {
        $tree->delete();
        return redirect()->route('trees.index')->with('success', 'Tree deleted successfully!');
    }
}
