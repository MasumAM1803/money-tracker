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
        $categoryIncome = DetailIncome::where('id', $id)->get();
        return IncomeResource::collection($categoryIncome);
    }

    public function store(IncomeRequest $request) {
        // Logic Store to Income DB
        $date_input = strtotime($request->date);
        $month_year_format = date('Y-m', $date_input);

        $income = Income::where('user_id', $request->user_id)
            ->where('date_income', 'LIKE', '%' . $month_year_format . '%')
            ->first();
        $count_data = Income::get()->count();

        if ($income) {
            // Update table Income 
            Income::find($income->id)->update([
                'total' => $income->total + $request->sub_total
            ]);

            // Store table DetailIncome 
            DetailIncome::create([
                'name' => $request->name,
                'sub_total' => $request->sub_total,
                'category_id' => $request->category_id,
                'income_id' => $income->id,
                'date_income' => $request->date,
                'description' => $request->description
            ]);
        } else {
            Income::create([
                'total' => $request->sub_total,
                'user_id' => $request->user_id,
                'date_income' => $request->date,
            ]);
            DetailIncome::create([
                'name' => $request->name,
                'sub_total' => $request->sub_total,
                'category_id' => $request->category_id,
                'income_id' => $count_data + 1,
                'date_income' => $request->date,
                'description' => $request->description
            ]);
        }

        return to_route('dashboard');
    }

    public function update(IncomeRequest $request, $id) {
        $detail_income = DetailIncome::find($id);
        $date_income = null;
        $sub_total_gap = abs($detail_income->sub_total - $request->sub_total);

        $get_date = DetailIncome::where('id', $id)->pluck('date_income');
        foreach ($get_date as $value) {
            $date = new Carbon($value);
            $date_income = $date->format('Y-m');
        }

        $income = Income::where('date_income', 'LIKE', '%' . $date_income . '%')->first();
        if ($detail_income->sub_total > $request->sub_total) {
            Income::find($income->id)->update([
                'total' => $income->total - $sub_total_gap
            ]);
        } else {
            Income::find($income->id)->update([
                'total' => $income->total + $sub_total_gap
            ]);
        }

        $detail_income->update($request->all());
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
