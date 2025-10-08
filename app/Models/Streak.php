<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Streak extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'group_id',
        'type',
        'description',
        'points',
        'earned_date'
    ];

    protected $casts = [
        'earned_date' => 'date'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function group()
    {
        return $this->belongsTo(Group::class);
    }

    // Scope untuk filter berdasarkan periode
    public function scopeThisMonth($query)
    {
        return $query->whereMonth('earned_date', Carbon::now()->month)
                    ->whereYear('earned_date', Carbon::now()->year);
    }

    public function scopeThisYear($query)
    {
        return $query->whereYear('earned_date', Carbon::now()->year);
    }

    public function scopeByGroup($query, $groupId)
    {
        return $query->where('group_id', $groupId);
    }
}