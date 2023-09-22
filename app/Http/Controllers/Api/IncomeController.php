<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\IncomeRequest;
use App\Http\Resources\IncomeResource;
use App\Models\DetailIncome;
use App\Models\Income;
use Carbon\Carbon;
use Illuminate\Http\Request;

class IncomeController extends Controller
{
    public function index() {
        $categoryIncome = Income::get();
        return IncomeResource::collection($categoryIncome);
    }
    
    public function show($id) {
        $categoryIncome = Income::where('id', $id)->get();
        return IncomeResource::collection($categoryIncome);
    }

    public function store(IncomeRequest $request) {
        Income::create([
            'total' => $request->name,
            'user_id' => $request->user_id,
            'date_income' => $request->date_income
        ]);
    }

    public function update(IncomeRequest $request, $id) {
        Income::find($id)->update($request->all());

        return to_route('dashboard');
    }

    public function destroy($id) {

        $detail_income = DetailIncome::find($id);
        $temp_total = $detail_income->sub_total;
        $date_income = null;

        $get_date = DetailIncome::where('id', $id)->pluck('date_income');
        foreach ($get_date as $value) {
            $date = new Carbon($value);
            $date_income = $date->format('Y-m');
        }

        $detail_income->delete();
        
        if (DetailIncome::where('date_income', 'LIKE', '%'.$date_income.'%')->exists()) {
            $income = Income::where('date_income', 'LIKE', '%'.$date_income.'%')->first();
            Income::find($income->id)->update([
                'total' => $income->total - $temp_total
            ]);
        } else {
            $income = Income::where('date_income', 'LIKE', '%'.$date_income.'%')->first();
            // METHOD 1
            Income::find($income->id)->update([
                'total' => 0
            ]);
            // METHOD 2
            // Income::find($date_income)->delete();
        }

        return to_route('dashboard');
    }
}
