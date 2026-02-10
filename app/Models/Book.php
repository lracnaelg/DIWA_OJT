<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    //
        protected $fillable = [
        'title',
        'description',
        'cover_image',
        'teacher_id',
    ];
 
    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }
 
    public function students()
    {
        return $this->belongsToMany(User::class, 'book_assignments', 'book_id', 'student_id')
                    ->withPivot('assigned_at');
    }

}
