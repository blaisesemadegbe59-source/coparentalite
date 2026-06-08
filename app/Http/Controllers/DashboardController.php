<?php

namespace App\Http\Controllers;

use App\Models\Family;
use App\Models\Child;
use App\Models\Expense;
use App\Models\Event;

class DashboardController extends Controller
{
    public function index()
    {
        $families = Family::with('children')->latest()->get();

        $totalFamilies = Family::count();

        $totalChildren = Child::count();

        $activeFamilies = Family::where('status', 'Active')->count();

        $totalExpenses = Expense::sum('amount');

        $totalEvents = Event::count();

        $recentExpenses = Expense::latest()->take(5)->get();

        $recentFamilies = Family::latest()->take(3)->get();

$recentEvents = Event::latest()->take(3)->get();

$recentChildren = Child::latest()->take(3)->get();

        return view('dashboard', compact(
            'families',
            'totalFamilies',
            'totalChildren',
            'activeFamilies',
            'totalExpenses',
            'totalEvents',
            'recentExpenses',
            'recentFamilies',
            'recentEvents',
            'recentChildren',
        ));
    }
}
