<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailIncome extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'sub_total',
        'category_id',
        'income_id',
        'date_income'
    ];

    public function income() {
        return $this->belongsTo(Income::class, 'income_id');
    }

    public function category() {
        return $this->belongsTo(CategoryIncome::class, 'category_id');
    }
}
