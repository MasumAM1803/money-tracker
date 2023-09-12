<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Income extends Model
{
    use HasFactory;

    protected $fillable = [
        'total',
        'user_id',
        'date_income'
    ];

    protected function user() {
        return $this->belongsTo(User::class, 'user_id');
    }

    protected function details() {
        return $this->hasMany(DetailIncome::class);
    }
}
