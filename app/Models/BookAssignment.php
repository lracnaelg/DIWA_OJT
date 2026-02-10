<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookAssignment extends Model
{
    protected $fillable = [
        'student_id',
        'book_id',
        'assigned_at',
    ];

    protected $casts = [
        'assigned_at' => 'datetime',
    ];

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function book()
    {
        return $this->belongsTo(Book::class, 'book_id');
    }
}
