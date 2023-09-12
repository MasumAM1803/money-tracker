<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CategoryRequest;
use App\Http\Resources\CategoryExpenseResource;
use App\Models\CategoryExpense;
use Illuminate\Http\Request;

class CategoryExpenseController extends Controller
{
    public function index() {
        $categoryExpense = CategoryExpense::get();
        return CategoryExpenseResource::collection($categoryExpense);
    }
    
    public function show($id) {
        $categoryExpense = CategoryExpense::where('id', $id)->get();
        return CategoryExpenseResource::collection($categoryExpense);
    }

    public function store(CategoryRequest $request) {
        CategoryExpense::create([
            'name' => $request->name,
            'description' => $request->description
        ]);
    }

    public function update(CategoryRequest $request, $id) {
        CategoryExpense::find($id)->update($request->all());

        return to_route('admin.category');
    }

    public function destroy($id) {

        CategoryExpense::find($id)->delete();

        return to_route('admin.category');
    }
}
