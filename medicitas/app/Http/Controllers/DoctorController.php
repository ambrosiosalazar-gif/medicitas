<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\Specialty;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    public function index() {
        $doctors = Doctor::with('specialty')->get();
        return view('doctors.index', compact('doctors'));
    }

    public function create() {
        $specialties = Specialty::all();
        return view('doctors.create', compact('specialties'));
    }

    public function store(Request $request) {
        $request->validate(['first_name' => 'required', 'last_name' => 'required', 'license_number' => 'required', 'specialty_id' => 'required']);
        Doctor::create($request->all());
        return redirect()->route('doctors.index');
    }

    public function edit($id) {
        $doctor = Doctor::findOrFail($id);
        $specialties = Specialty::all();
        return view('doctors.edit', compact('doctor', 'specialties'));
    }

    public function update(Request $request, $id) {
        $doctor = Doctor::findOrFail($id);
        $doctor->update($request->all());
        return redirect()->route('doctors.index');
    }

    public function destroy($id) {
        $doctor = Doctor::findOrFail($id);
        $doctor->delete();
        return redirect()->route('doctors.index');
    }
}