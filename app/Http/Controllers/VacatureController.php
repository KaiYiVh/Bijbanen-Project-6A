<?php

namespace App\Http\Controllers;

use App\Models\Vacature;

class VacatureController extends Controller
{
    public function index()
    {
        $vacature = Vacature::with('branche')->get();

        return view('vacature.index', compact('vacature'));
    }

    public function show($id)
    {
        $vacature = Vacature::findOrFail($id);

        return view('vacature.show', compact('vacature'));
    }
}
