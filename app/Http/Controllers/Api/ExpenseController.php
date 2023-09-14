<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ExpenseRequest;
use App\Http\Resources\ExpenseResource;
use App\Models\DetailExpense;
use App\Models\Expense;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ExpenseController extends Controller
{

    public function index()
    {
        $user_id = 1;

        $expenses = DB::table('expenses AS e')
        ->join('users AS u', 'e.user_id', 'u.id')
        ->join('detail_expenses AS de', 'expenses.id', 'de.expense_id')
        ->join('category_expenses AS ce', 'de.category_id', 'ce.id')
        ->where('u.id', $user_id)
        ->select('e.name AS bor', 'u.*', 'de.name AS name_expenses', 'ce.name AS category_name')
        ->get();

        return ExpenseResource::collection($expenses);
    }

    public function show($id)
    {
        $categoryExpense = Expense::where('id', $id)->get();
        return ExpenseResource::collection($categoryExpense);
    }

    public function store(ExpenseRequest $request)
    {
        // $expenses = Expense::where('user_id', $request->user_id)->get()->toArray();
        // $expenses_filtered = [];
        // if (in_array($request->date, $expenses)) {
        //     array_push($expenses_filtered, $expenses);
        // }
        // Expense::create([
        //     'total' => $expenses->total + $request->price,
        // ]);

        // DetailExpense::create([
        //     'name' => $request->name,
        //     'sub_total' => $request->price,
        //     'category_id' => $request->category_id,
        //     'date_expense' => $request->date,
        //     'description' => $request->description
        // ]);

        // return $expenses_filtered;
        return $request;
        // return to_route('dashboard');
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
