<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ExpenseRequest;
use App\Http\Resources\ExpenseResource;
use App\Models\DetailExpense;
use App\Models\Expense;
use Carbon\Carbon;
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
        $detail_expense = DetailExpense::where('id', $id)->get();
        return ExpenseResource::collection($detail_expense);
    }

    public function store(ExpenseRequest $request)
    {
        // Logic Store to Expense DB
        $expenses_filtered = [];
        // $type_data = null;

        $dateInput = strtotime($request->date);
        $dateInput = date('M-Y', $dateInput);

        $expenses = Expense::where('user_id', $request->user_id)->get();
        $count_data = Expense::get()->count();

        foreach ($expenses as $item) {
            $date = new Carbon($item->date_expense);
            $item->date = $date->format('M-Y');
            // $date_formatted = $date->format('M-Y');
            if ($item->date == $dateInput) {
                // array_push($expenses_filtered, $item);

                // Update table Expense
                Expense::find($item->id)->update([
                    'total' => $item->total + $request->price
                ]);

                // Store table DetailExpense
                DetailExpense::create([
                    'name' => $request->name,
                    'sub_total' => $request->price,
                    'category_id' => $request->category_id,
                    'expense_id' => $item->id,
                    'date_expense' => $request->date,
                    'description' => $request->description
                ]);
            } else {
                Expense::create([
                    'total' => $request->price,
                    'user_id' => $request->user_id,
                    'date_expense' => $request->date,
                ]);

                DetailExpense::create([
                    'name' => $request->name,
                    'sub_total' => $request->price,
                    'category_id' => $request->category_id,
                    'expense_id' => $count_data + 1,
                    'date_expense' => $request->date,
                    'description' => $request->description
                ]);

                // break;
            }
        }

        // return gettype($type_data);
        // return $expenses_filtered;
        return $request;
        // return to_route('dashboard');
    }

    public function update(ExpenseRequest $request, $id)
    {
        $detail_expense = DetailExpense::find($id);
        $date_expense = null;
        $sub_total_gap = abs($detail_expense->sub_total - $request->sub_total);

        $get_date = DetailExpense::where('id', $id)->pluck('date_expense');
        foreach ($get_date as $value) {
            $date = new Carbon($value);
            $date_expense = $date->format('Y-m');
        }

        $expense = Expense::where('date_expense', 'LIKE', '%' . $date_expense . '%')->first();
        if ($detail_expense->sub_total > $request->sub_total) {
            Expense::find($expense->id)->update([
                'total' => $expense->total - $sub_total_gap
            ]);
        } else {
            Expense::find($expense->id)->update([
                'total' => $expense->total + $sub_total_gap
            ]);
        }

        $detail_expense->update($request->all());
        // return to_route('dashboard');
    }

    public function destroy($id)
    {
        $detail_expense = DetailExpense::find($id);
        $temp_total = $detail_expense->sub_total;
        $date_expense = null;

        $get_date = DetailExpense::where('id', $id)->pluck('date_expense');
        foreach ($get_date as $value) {
            $date = new Carbon($value);
            $date_expense = $date->format('Y-m');
        }

        $detail_expense->delete();
        // $date_expense = '2014-04';
        // $expense = Expense::where('date_expense', 'LIKE', '%'.$date_expense.'%')->first();

        if (DetailExpense::where('date_expense', 'LIKE', '%' . $date_expense . '%')->exists()) {
            $expense = Expense::where('date_expense', 'LIKE', '%' . $date_expense . '%')->first();
            Expense::find($expense->id)->update([
                'total' => $expense->total - $temp_total
            ]);
        } else {
            $expense = Expense::where('date_expense', 'LIKE', '%' . $date_expense . '%')->first();
            // METHOD 1
            Expense::find($expense->id)->update([
                'total' => 0
            ]);
            // METHOD 2
            // Expense::find($date_expense)->delete();
        }
        return to_route('dashboard');
    }
}
