<?php

namespace App\Http\Controllers;

use App\Models\Volunteer;
use Illuminate\Http\Request;

class VolunteerController extends Controller
{
    public function create()
    {
        return view('volunteer.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'reason' => 'required|string',
        ]);

        Volunteer::create($request->all());

        return redirect()->route('volunteer.create')
            ->with('success', 'Terima kasih! Pendaftaran Anda telah kami terima.');
    }
}
