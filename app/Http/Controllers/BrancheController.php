<?php

namespace App\Http\Controllers;

use App\Models\Branche;
use Illuminate\Http\Request;

class BrancheController extends Controller
{
    public function index()
    {
        $branches = Branche::all();
        return view('Branche.index', compact('branches'));
    }

        public function show($id)
    {
        $branches = Branche::findOrFail($id);
        return view('Branche.show', compact('branches'));
    }
}
