<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ExpenseRequest;
use App\Http\Resources\ExpenseResource;
use App\Models\Expense;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    public function index() {
        $categoryExpense = Expense::get();
        return ExpenseResource::collection($categoryExpense);
    }
    
    public function show($id) {
        $categoryExpense = Expense::where('id', $id)->get();
        return ExpenseResource::collection($categoryExpense);
    }

    public function store(ExpenseRequest $request) {
        Expense::create([
            'total' => $request->name,
            'user_id' => $request->user_id,
            'date_income' => $request->date_income
        ]);
    }

    public function update(ExpenseRequest $request, $id) {
        Expense::find($id)->update($request->all());

        return to_route('dashboard');
    }

    public function destroy($id) {

        Expense::find($id)->delete();

        return to_route('dashboard');
    }
}
