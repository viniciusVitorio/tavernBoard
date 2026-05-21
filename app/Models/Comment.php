<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    protected $fillable = [
        'topic_id',
        'author',
        'content',
    ];

    public function topic()
    {
        return $this->belongsTo(Topic::class);
    }
}