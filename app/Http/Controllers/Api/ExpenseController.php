<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ExpenseRequest;
use App\Http\Resources\ExpenseResource;
use App\Models\Expense;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ExpenseController extends Controller
{

    public function index()
    {
        $user_id = 6;

        $expenses = Expense::join('users', 'expenses.user_id', 'users.id')
        ->join('detail_expenses', 'expenses.id', 'detail_expenses.expense_id')
        ->where('users.id', $user_id)
        ->get();

        // $expenses = DB::table('expenses AS e')
        // ->join('users AS u', 'e.user_id', 'u.id')
        // ->join('detail_expenses AS de', 'expenses.id', 'de.expense_id')
        // ->join('category_expenses AS ce', 'de.category_id', 'ce.id')
        // ->where('u.id', $user_id)
        // ->select('e.name AS bor', 'u.*', 'de.name AS name_expenses', 'ce.name AS category_name')
        // ->get();

        return ExpenseResource::collection($expenses);
    }

    public function show($id)
    {
        $categoryExpense = Expense::where('id', $id)->get();
        return ExpenseResource::collection($categoryExpense);
    }

    public function store(ExpenseRequest $request)
    {
        Expense::create([
            'total' => $request->name,
            'user_id' => $request->user_id,
            'date_income' => $request->date_income
        ]);
    }

    public function update(ExpenseRequest $request, $id)
    {
        Expense::find($id)->update($request->all());

        return to_route('dashboard');
    }

    public function destroy($id)
    {

        Expense::find($id)->delete();

        return to_route('dashboard');
    }
}
