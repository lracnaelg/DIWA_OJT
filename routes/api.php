<?php

use App\Http\Controllers\BookAssignmentController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Book assignment API routes
Route::middleware(['web', 'auth'])->group(function () {
    // Get all students for assignment dropdown
    Route::get('/students', function () {
        $students = \App\Models\User::where('role', 'student')
            ->select('id', 'name')
            ->orderBy('name')
            ->get();
        
        return response()->json(['students' => $students]);
    });

    // Get all students with assignment status for specific book
    Route::get('/students/with-status/{book}', function ($bookId) {
        $book = \App\Models\Book::findOrFail($bookId);
        
        // Only teachers can see this for their books
        if (auth()->user()->role !== 'teacher' || $book->teacher_id !== auth()->id()) {
            return response()->json(['students' => []]);
        }
        
        $assignedStudentIds = $book->students()->pluck('student_id')->toArray();
        
        $students = \App\Models\User::where('role', 'student')
            ->select('id', 'name')
            ->orderBy('name')
            ->get()
            ->map(function ($student) use ($assignedStudentIds) {
                $student->is_assigned = in_array($student->id, $assignedStudentIds);
                return $student;
            });
        
        return response()->json(['students' => $students]);
    });

    // Get available students (not yet assigned to specific book)
    Route::get('/students/available/{book}', function ($bookId) {
        $book = \App\Models\Book::findOrFail($bookId);
        
        // Only teachers can see available students for their books
        if (auth()->user()->role !== 'teacher' || $book->teacher_id !== auth()->id()) {
            return response()->json(['students' => []]);
        }
        
        $assignedStudentIds = $book->students()->pluck('student_id')->toArray();
        
        $availableStudents = \App\Models\User::where('role', 'student')
            ->whereNotIn('id', $assignedStudentIds)
            ->select('id', 'name')
            ->orderBy('name')
            ->get();
        
        return response()->json(['students' => $availableStudents]);
    });

    // Get books assigned to current student
    Route::get('/my-books', function () {
        try {
            if (auth()->user()->role !== 'student') {
                return response()->json(['books' => []]);
            }
            
            $books = auth()->user()->assignedBooks()
                ->with('teacher')
                ->get();
            
            return response()->json(['books' => $books]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    });

    // Unassign book from student
    Route::delete('/books/{book}/unassign/{student}', function ($bookId, $studentId) {
        $book = \App\Models\Book::findOrFail($bookId);
        
        // Only teachers can unassign their books
        if (auth()->user()->role !== 'teacher' || $book->teacher_id !== auth()->id()) {
            return response()->json(['message' => 'Access denied'], 403);
        }
        
        $student = \App\Models\User::findOrFail($studentId);
        
        // Verify the student is actually a student
        if ($student->role !== 'student') {
            return response()->json(['message' => 'Can only unassign from students'], 400);
        }
        
        // Check if the assignment exists
        $isAssigned = $book->students()->where('student_id', $studentId)->exists();
        if (!$isAssigned) {
            return response()->json(['message' => 'This book is not assigned to this student'], 400);
        }
        
        // Unassign the book
        $book->students()->detach($studentId);
        
        return response()->json([
            'message' => 'Book unassigned successfully!',
            'student' => $student->name,
            'book' => $book->title
        ]);
    });
});
