<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TripBudget extends Model
{
    protected $table = 'trip_budgets';

    protected $fillable = ['trip', 'fare', 'stay', 'food', 'note'];

    protected $casts = ['fare' => 'decimal:2', 'stay' => 'decimal:2', 'food' => 'decimal:2'];
}
