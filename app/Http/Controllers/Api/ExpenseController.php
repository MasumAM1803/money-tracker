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
        $expense = DetailExpense::where('id', $id)->get();
        return ExpenseResource::collection($expense);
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
        Expense::find($id)->update($request->all());

        return to_route('dashboard');
    }

    public function destroy($id)
    {
        $detail_expense = DetailExpense::find($id);
        $temp_total = $detail_expense->total;
        // $detail_expense->delete();

        // $getDate = DetailExpense::where('id', $id)->pluck('date_expense');
        // foreach ($getDate as $value) {
        //     $date = new Carbon($value);
        //     $date_expense = $date->format('Y-m');
        // }
        $date_expense = '2014-02';
        // $getDetailData = DetailExpense::where('date_expense', 'LIKE', '%'.$date_expense.'%')->get();

        if (DetailExpense::where('date_expense', 'LIKE', '%'.$date_expense.'%')->exists()) {
            $expense = Expense::where('date_expense', 'LIKE', '%'.$date_expense.'%');
            $expense->update([
                'total' => $expense->total - $temp_total
            ]);
        } else {
            $expense = Expense::where('date_expense', 'LIKE', '%'.$date_expense.'%');
            $expense->update([
                'total' => 0
            ]);
        }


        


        return $datas;
        // return to_route('dashboard');
    }
}
