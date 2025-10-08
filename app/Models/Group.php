<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Group extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'invite_code',
    ];


    public function users()
    {
        return $this->belongsToMany(User::class)
                    ->withPivot('role')
                    ->withTimestamps();
    }


    public function todos()
    {
        return $this->hasMany(ToDoList::class);
    }

    public function notes()
    {
        return $this->hasMany(Note::class);
    }
}