<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Note extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'content',
        'user_id',
        'group_id',
        'last_edited_by'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function group()
    {
        return $this->belongsTo(Group::class);
    }

    public function lastEditedBy()
    {
        return $this->belongsTo(User::class, 'last_edited_by');
    }

    public function streaks()
    {
        return $this->hasMany(Streak::class, 'user_id', 'user_id')
            ->where('type', 'note')
            ->where('description', 'like', '%' . $this->title . '%');
    }


    public function getWordCountAttribute()
    {
        return str_word_count(strip_tags($this->content));
    }
}