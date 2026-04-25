<?php

namespace App\Http\Controllers;

use App\Models\Guest;
use Illuminate\Http\Request;

class GuestController extends Controller
{
    public function index()
    {
        $guests = Guest::all();
        return view('guests.index', compact('guests'));
    }

    public function create()
    {
        return view('guests.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'full_name' => 'required',
            'email' => 'required|email|unique:guests',
            'phone' => 'required',
            'nationality' => 'required',
            'id_number' => 'required|unique:guests',
        ]);

        Guest::create($request->all());

        return redirect('/guests');
    }

    public function show(Guest $guest)
    {
        $reservations = $guest->reservations;
        return view('guests.show', compact('guest', 'reservations'));
    }

    public function edit(Guest $guest)
    {
        return view('guests.edit', compact('guest'));
    }

    public function update(Request $request, Guest $guest)
    {
        $guest->update($request->all());
        return redirect('/guests');
    }
}