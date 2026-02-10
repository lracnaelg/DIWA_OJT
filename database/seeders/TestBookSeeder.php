<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Book;

class TestBookSeeder extends Seeder
{
    public function run(): void
    {
        $teacher = User::where('role', 'teacher')->first();
        
        if ($teacher) {
            $book = Book::create([
                'title' => 'Test Book for Delete',
                'description' => 'This is a test book to verify delete functionality works with cascade delete.',
                'teacher_id' => $teacher->id,
            ]);
            
            echo "Test book '{$book->title}' created successfully!\n";
        }
    }
}
