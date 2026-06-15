<?php

namespace App\Http\Controllers;

use App\Models\Specialty;
use Illuminate\Http\Request;

class SpecialtyController extends Controller
{
    public function index() {
        $specialties = Specialty::all();
        return view('specialties.index', compact('specialties'));
    }

    public function create() {
        return view('specialties.create');
    }

    public function store(Request $request) {
        $request->validate(['name' => 'required', 'description' => 'required']);
        Specialty::create($request->all());
        return redirect()->route('specialties.index');
    }

    public function edit($id) {
        $specialty = Specialty::findOrFail($id);
        return view('specialties.edit', compact('specialty'));
    }

    public function update(Request $request, $id) {
        $request->validate(['name' => 'required', 'description' => 'required']);
        $specialty = Specialty::findOrFail($id);
        $specialty->update($request->all());
        return redirect()->route('specialties.index');
    }

    public function destroy($id) {
        $specialty = Specialty::findOrFail($id);
        $specialty->delete();
        return redirect()->route('specialties.index');
    }
}