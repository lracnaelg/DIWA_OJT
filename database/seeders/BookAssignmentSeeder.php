<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Book;

class BookAssignmentSeeder extends Seeder
{
    public function run(): void
    {
        $student = User::where('role', 'student')->first();
        $book = Book::first();

        if ($student && $book) {
            // Assign the book to the student
            $student->assignedBooks()->attach($book->id, [
                'assigned_at' => now()
            ]);
            
            echo "Book '{$book->title}' assigned to student '{$student->name}'\n";
        }
    }
}
