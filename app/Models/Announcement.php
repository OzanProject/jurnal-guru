<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    protected $fillable = [
        'title',
        'content',
        'target_role',
        'is_active',
        'created_by'
    ];

    public function author()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
