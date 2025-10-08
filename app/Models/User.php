<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'password',
        'gender',
        'DoB',
        'email',
        'current_streak',
        'max_streak',
        'total_points',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'DoB' => 'date',
        'current_streak' => 'integer',
        'max_streak' => 'integer',
        'total_points' => 'integer',
    ];

    public function notes(){
        return $this->hasMany(Note::class);
    }

    public function todos(){
        return $this->hasMany(ToDoList::class);
    }

    public function groups()
    {
        return $this->belongsToMany(Group::class)->withTimestamps()->withPivot('role');
    }

   
    public function streaks()
    {
        return $this->hasMany(Streak::class);
    }

  
    public function getStreakAttribute()
    {
        $noteWords = $this->notes->sum(function ($note) {
            return str_word_count($note->content);
        });

        $completedTodos = $this->todos->where('is_done', true)->count();

        return $noteWords + $completedTodos;
    }
}