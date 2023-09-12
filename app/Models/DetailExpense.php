<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailExpense extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'sub_total',
        'category_id',
        'expense_id',
        'date_expense'
    ];

    public function expense() {
        return $this->belongsTo(Expense::class, 'expense_id');
    }

    public function category() {
        return $this->belongsTo(CategoryExpense::class, 'category_id');
    }
}
