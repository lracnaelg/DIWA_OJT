<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\User;
use Illuminate\Http\Request;

class BookAssignmentController extends Controller
{
    public function assign(Request $request, Book $book)
    {
        // Only teachers can assign books
        if (auth()->user()->role !== 'teacher') {
            return response()->json(['message' => 'Access denied'], 403);
        }

        // Verify the teacher owns this book
        if ($book->teacher_id !== auth()->id()) {
            return response()->json(['message' => 'You can only assign your own books'], 403);
        }

        $request->validate([
            'student_id' => 'required|exists:users,id'
        ]);

        $student = User::findOrFail($request->student_id);

        // Verify the student is actually a student
        if ($student->role !== 'student') {
            return response()->json(['message' => 'You can only assign books to students'], 400);
        }

        // Check if already assigned
        $alreadyAssigned = $book->students()->where('student_id', $student->id)->exists();
        if ($alreadyAssigned) {
            return response()->json(['message' => 'This book is already assigned to this student'], 400);
        }

        // Assign the book
        $book->students()->attach($student->id, [
            'assigned_at' => now()
        ]);

        return response()->json([
            'message' => 'Book assigned successfully!',
            'student' => $student->name,
            'book' => $book->title
        ]);
    }
}
