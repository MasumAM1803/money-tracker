<?php

namespace App\Http\Controllers;

use App\Models\CategoryExpense;
use App\Models\DetailExpense;
use App\Models\Expense;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class TrackerController extends Controller
{
    public function index() {
        $user_id = Auth::id();

        // $expenses = Expense::join('users', 'expenses.user_id', 'users.id')
        // ->join('detail_expenses', 'expenses.id', 'detail_expenses.expense_id')
        // ->where('users.id', $user_id)
        // ->get();

        $expenses = DB::table('expenses AS e')
        ->join('users AS u', 'e.user_id', 'u.id')
        ->join('detail_expenses AS de', 'e.id', 'de.expense_id')
        ->join('category_expenses AS ce', 'de.category_id', 'ce.id')
        ->where('u.id', $user_id)
        ->select('e.*', 
            'u.*', 
            'de.name AS name_expenses', 'de.description AS description', 'de.sub_total AS sub_total', 'de.date_expense AS date_expense',
            'ce.id AS category_id', 'ce.name AS category_name'
        )
        ->orderBy('e.date_expense', 'DESC')
        ->get();

        foreach ($expenses as $item) {
            $date = new Carbon( $item->date_expense );
            $item->date_expense = $date->format('d-M-Y');
        }


        $date_expense = DetailExpense::orderBy('date_expense', 'DESC')
            ->select('date_expense')
            ->get();

        $date_expense_filtered = [];
        foreach ($date_expense as $item) {
            $date = new Carbon( $item->date_expense );
            $item->date_expense = $date->format('d-M-Y');
            $item->day = $date->format('d');
            $item->month = $date->format('M');
            $item->year = $date->format('Y');

            foreach ($expenses as $expense) {
                if ($expense->date_expense == $item->date_expense) {
                    if (!in_array($item, $date_expense_filtered,)) {
                        array_push($date_expense_filtered, $item);
                    }
                }
            }
        }

        $categories = CategoryExpense::orderBy('name', 'ASC')->get();
        
        return Inertia::render('Dashboard', compact('expenses', 'categories', 'date_expense', 'date_expense_filtered'));
    }

    public function createExpense() {
        $user_id = Auth::id();
        $categories = CategoryExpense::orderBy('name', 'ASC')->get();

        return Inertia::render('Tracker/Expense/Create', compact('user_id', 'categories'));
    }

    public function editExpense() {
        $categories = CategoryExpense::orderBy('name', 'ASC')->get();

        return Inertia::render('Tracker/Expense/Edit', compact('categories'));
    }

    public function showExpense() {
        return Inertia::render('Tracker/Expense/Detail');
    }
}
