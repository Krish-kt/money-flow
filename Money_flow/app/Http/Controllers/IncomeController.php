<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;

class IncomeController extends Controller
{
    // Show all income records
    public function index()
    {
        $incomes = Transaction::where('type', 'income')->get();
        return view('income.index', compact('incomes'));
    }

    // Show the income form
    public function create()
    {
        return view('income.create'); // Ensure 'resources/views/income/create.blade.php' exists
    }

    // Store a new income record
    public function store(Request $request)
    {
        // Validate input data
        $request->validate([
            'income_source' => 'required|string|max:255',
            'amount' => 'required|numeric',
            'date_received' => 'required|date',
            'income_category' => 'required|string|max:255',
            'payment_method' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        // Store income data in the transactions table
        Transaction::create([
            'title' => $request->income_source,
            'amount' => $request->amount,
            'date' => $request->date_received,
            'category' => $request->income_category,
            'payment_method' => $request->payment_method,
            'type' => 'income',
            'description' => $request->description,
        ]);

        // Redirect to dashboard with success message
        return redirect()->route('dashboard')->with('success', 'Income added successfully!');
    }
}
