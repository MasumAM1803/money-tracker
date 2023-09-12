<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CategoryRequest;
use App\Http\Resources\CategoryIncomeResource;
use App\Models\CategoryIncome;
use Illuminate\Http\Request;

class CategoryIncomeController extends Controller
{
    public function index() {
        $categoryIncome = CategoryIncome::get();
        return CategoryIncomeResource::collection($categoryIncome);
    }
    
    public function show($id) {
        $categoryIncome = CategoryIncome::where('id', $id)->get();
        return CategoryIncomeResource::collection($categoryIncome);
    }

    public function store(CategoryRequest $request) {
        CategoryIncome::create([
            'name' => $request->name,
            'description' => $request->description
        ]);
    }

    public function update(CategoryRequest $request, $id) {
        CategoryIncome::find($id)->update($request->all());

        return to_route('admin.category');
    }

    public function destroy($id) {

        CategoryIncome::find($id)->delete();

        return to_route('admin.category');
    }
}
