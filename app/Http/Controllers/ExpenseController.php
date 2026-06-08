<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    /**
     * Afficher les dépenses
     */
  public function index()
{
    $expenses = Expense::with(['family', 'child'])
        ->latest()
        ->get();

    $families = \App\Models\Family::with('children')->get();

    $totalExpenses = Expense::sum('amount');

    return view('expenses.index', compact(
        'expenses',
        'families',
        'totalExpenses'
    ));
}

    /**
     * Ajouter une dépense
     */
 public function store(Request $request)
{
    Expense::create([

        'title' => $request->title,
        'amount' => $request->amount,
        'category' => $request->category,
        'paid_by' => $request->paid_by,
        'status' => 'Payé',

        'family_id' => $request->family_id,
        'child_id' => $request->child_id,

    ]);

    return redirect()->back();
}

    /**
     * Supprimer
     */
    public function destroy(Expense $expense)
    {
        $expense->delete();

        return redirect()->back();
    }
}
