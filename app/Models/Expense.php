<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    use HasFactory;

    protected $fillable = [
        'total',
        'user_id',
        'date_expense',
    ];

    protected function user() {
        return $this->belongsTo(User::class, 'user_id');
    }

    protected function details() {
        return $this->hasMany(DetailExpense::class);
    }
}
