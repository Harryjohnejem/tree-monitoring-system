<?php

namespace App\Http\Controllers;

use App\Models\Tree;
use Illuminate\Http\Request;

class MapController extends Controller
{
    /**
     * Display the map with tree markers.
     */
    public function index()
    {
        $trees = Tree::all();
        return view('map', compact('trees'));
    }
}
