<?php

namespace App\Http\Controllers;

use App\Models\Family;
use Illuminate\Http\Request;

class FamilyController extends Controller
{
    public function index()
    {
        // IMPORTANT: charger les enfants
        $families = Family::with('children')->latest()->get();

        return view('families.index', compact('families'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'children_count' => 'required|integer',
            'status' => 'required|string'
        ]);

        Family::create([
            'name' => $request->name,
            'children_count' => $request->children_count,
            'status' => $request->status,
        ]);

        return redirect()->back();
    }

    public function destroy(Family $family)
    {
        $family->delete();
        return redirect()->back();
    }
    public function show(Family $family)
{
    $family->load([
        'children.expenses',
        'expenses'
    ]);

    $totalExpenses = $family->expenses->sum('amount');

    return view('families.show', compact(
        'family',
        'totalExpenses'
    ));
}
}

