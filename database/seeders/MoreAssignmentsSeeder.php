<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Book;

class MoreAssignmentsSeeder extends Seeder
{
    public function run(): void
    {
        $teacher = User::where('role', 'teacher')->first();
        $students = User::where('role', 'student')->get();
        $book = Book::first();

        if ($teacher && $book && $students->count() > 0) {
            foreach ($students as $student) {
                // Check if student already has this book
                $alreadyAssigned = $student->assignedBooks()->where('book_id', $book->id)->exists();
                
                if (!$alreadyAssigned) {
                    $student->assignedBooks()->attach($book->id, [
                        'assigned_at' => now()
                    ]);
                    
                    echo "Book '{$book->title}' assigned to student '{$student->name}'\n";
                } else {
                    echo "Student '{$student->name}' already has book '{$book->title}'\n";
                }
            }
        }
    }
}
