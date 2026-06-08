<?php

namespace App\Http\Controllers;

use App\Models\Child;
use Illuminate\Http\Request;

class ChildController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'family_id' => 'required|exists:families,id',
            'name' => 'required|string',
            'age' => 'required|integer',
        ]);

        Child::create([
            'family_id' => $request->family_id,
            'name' => $request->name,
            'age' => $request->age,
        ]);

        return redirect()->back();
    }

    public function update(Request $request, Child $child)
    {
        $request->validate([
            'name' => 'required|string',
            'age' => 'required|integer',
        ]);

        $child->update([
            'name' => $request->name,
            'age' => $request->age,
        ]);

        return redirect()->back();
    }

    public function destroy(Child $child)
    {
        $child->delete();

        return redirect()->back();
    }
}
