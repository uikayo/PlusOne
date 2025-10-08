<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserStreakSummary extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'total_streaks',
        'current_month_streaks',
        'current_year_streaks',
        'last_activity_date'
    ];

    protected $casts = [
        'last_activity_date' => 'date'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}