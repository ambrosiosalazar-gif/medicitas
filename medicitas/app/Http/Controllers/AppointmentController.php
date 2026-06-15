<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Doctor;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function create() {
        $doctors = Doctor::with('specialty')->get();
        return view('appointments.create', compact('doctors'));
    }

    public function store(Request $request) {
        $request->validate(['doctor_id' => 'required', 'date' => 'required', 'time' => 'required']);
        
        $appointment = Appointment::create([
            'user_id' => 1, 
            'doctor_id' => $request->doctor_id,
            'date' => $request->date,
            'time' => $request->time,
            'status' => 'Pending'
        ]);

        return redirect()->route('appointments.summary', $appointment->id);
    }

    public function summary($id) {
        $appointment = Appointment::with('doctor.specialty')->findOrFail($id);
        return view('appointments.summary', compact('appointment'));
    }
}