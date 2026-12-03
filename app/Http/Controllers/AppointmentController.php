<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate(['name' => ['required', 'string', 'max:150'], 'email' => ['nullable', 'email', 'max:190'], 'phone' => ['required', 'string', 'max:32'], 'preferred_at' => ['nullable', 'date', 'after:now'], 'message' => ['nullable', 'string', 'max:1000']]);
        Appointment::create($data);
        return back()->with('appointment_success', 'Thank you. The Warah studio will contact you to confirm.');
    }
}
