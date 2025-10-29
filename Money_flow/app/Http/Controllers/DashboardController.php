<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Expense;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function dashboard()
    {
        $today = Carbon::today();
        $yesterday = Carbon::yesterday();
        $last7Days = Carbon::today()->subDays(6);
        $last30Days = Carbon::today()->subDays(29);

        // Fetching expense summaries
        $todaysExpense = Expense::whereDate('date_of_expense', $today)->sum('amount');
        $yesterdaysExpense = Expense::whereDate('date_of_expense', $yesterday)->sum('amount');
        $last7DaysExpense = Expense::whereDate('date_of_expense', '>=', $last7Days)->sum('amount');
        $last30DaysExpense = Expense::whereDate('date_of_expense', '>=', $last30Days)->sum('amount');

        return view('dashboard', compact(
            'todaysExpense', 
            'yesterdaysExpense', 
            'last7DaysExpense', 
            'last30DaysExpense'
        ));
    }
}
