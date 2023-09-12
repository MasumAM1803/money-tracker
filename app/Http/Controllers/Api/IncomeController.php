<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\IncomeRequest;
use App\Http\Resources\IncomeResource;
use App\Models\Income;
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
            'date_expense' => $request->date_expense
        ]);
    }

    public function update(IncomeRequest $request, $id) {
        Income::find($id)->update($request->all());

        return to_route('dashboard');
    }

    public function destroy($id) {

        Income::find($id)->delete();

        return to_route('dashboard');
    }
}
