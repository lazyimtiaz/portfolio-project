<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\User;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    private function findUser($url_name) {
        return User::where('url_name', $url_name)->firstOrFail();
    }

    public function index($url_name){
        $user = $this->findUser($url_name);
        return view('pages.contact', compact('user'));
    }

    public function store(Request $request, $url_name)
    {
        $user = $this->findUser($url_name);

        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'appointment_date' => 'required|date',
            'appointment_time' => 'required|string',
            'message' => 'nullable|string',
        ]);

        // Convert "10:00 AM" → "10:00:00"
        $convertedTime = date("H:i:s", strtotime($request->appointment_time));

        // Prevent double booking for THIS specific user
        $exists = Contact::where('user_id', $user->id)
                        ->where('appointment_date', $request->appointment_date)
                        ->where('appointment_time', $convertedTime)
                        ->exists();

        if ($exists) {
            return back()->withErrors([
                'appointment_time' => 'This slot is already booked. Please choose another time.'
            ])->withInput();
        }

        Contact::create([
            'user_id' => $user->id,
            'name'  => $request->name,
            'email' => $request->email,
            'appointment_date' => $request->appointment_date,
            'appointment_time' => $convertedTime,
            'message' => $request->message,
        ]);

        return redirect()->back()->with('success', 'Appointment booked successfully!');
    }
}
