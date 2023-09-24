<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class IncomeRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'sub_total' => 'required|numeric',
            'category_id' => 'required|exists:App\Models\CategoryIncome,id',
            // 'user_id' => 'required|exists:App\Models\User,id',
            'date' => 'required',
            'description' => 'nullable|string',
        ];
    }
}
