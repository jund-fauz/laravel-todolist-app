<?php

namespace App\Http\Controllers;

use App\Models\Position;
use Illuminate\Http\Request;

class PositionController extends Controller
{
    public function update(Request $request, Position $position)
    {
        $request->validate([
            'position' => 'required|string|max:50',
        ]);
        $position->update([
            'name' => $request->position,
        ]);

        return redirect()->route('profile');
    }

    public function store(Request $request)
    {
        $request->validate([
            'position' => 'required|string|max:50',
        ]);
        Position::create([
            'name' => $request->position,
        ]);

        return redirect()->route('profile');
    }
}
