<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JournalEditRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'journal_id',
        'reason',
        'status',
        'expires_at'
    ];

    protected $casts = [
        'expires_at' => 'datetime'
    ];

    public function journal()
    {
        return $this->belongsTo(Journal::class);
    }
}
