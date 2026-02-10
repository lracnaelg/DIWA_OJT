<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index()
    {
        // Only teachers can see all books
        if (auth()->user()->role !== 'teacher') {
            return redirect()->route('dashboard')->with('error', 'Access denied');
        }
        
        $books = Book::where('teacher_id', auth()->id())->get();
        return view('books.index', compact('books'));
    }

    public function create()
    {
        // Only teachers can create books
        if (auth()->user()->role !== 'teacher') {
            return redirect()->route('dashboard')->with('error', 'Access denied');
        }
        
        return view('books.create');
    }

    public function store(Request $request)
    {
        // Only teachers can create books
        if (auth()->user()->role !== 'teacher') {
            return redirect()->route('dashboard')->with('error', 'Access denied');
        }
        
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        $book = new Book();
        $book->title = $request->title;
        $book->description = $request->description;
        $book->teacher_id = auth()->id();

        if ($request->hasFile('cover_image')) {
            $file = $request->file('cover_image');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('storage/covers'), $fileName);
            $book->cover_image = 'covers/' . $fileName;
        }

        $book->save();

        return redirect()->route('books.index')->with('success', 'Book created successfully!');
    }

    public function show(Book $book)
    {
        // Students can only view books assigned to them
        if (auth()->user()->role === 'student') {
            $isAssigned = $book->students()->where('student_id', auth()->id())->exists();
            if (!$isAssigned) {
                return redirect()->route('dashboard')->with('error', 'Access denied');
            }
        }
        
        // Load book with students and pivot data
        $book->load('students');
        
        return view('books.show', compact('book'));
    }

    public function edit(Book $book)
    {
        // Only teachers can edit books
        if (auth()->user()->role !== 'teacher') {
            return redirect()->route('dashboard')->with('error', 'Access denied');
        }
        
        // Only the book owner can edit it
        if ($book->teacher_id !== auth()->id()) {
            return redirect()->route('books.index')->with('error', 'You can only edit your own books');
        }
        
        return view('books.edit', compact('book'));
    }

    public function update(Request $request, Book $book)
    {
        // Only teachers can edit books
        if (auth()->user()->role !== 'teacher') {
            return redirect()->route('dashboard')->with('error', 'Access denied');
        }
        
        // Only the book owner can edit it
        if ($book->teacher_id !== auth()->id()) {
            return redirect()->route('books.index')->with('error', 'You can only edit your own books');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $book->title = $request->title;
        $book->description = $request->description;

        if ($request->hasFile('cover_image')) {
            // Delete old cover image if exists
            if ($book->cover_image && file_exists(public_path('storage/' . $book->cover_image))) {
                unlink(public_path('storage/' . $book->cover_image));
            }

            $file = $request->file('cover_image');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('storage/covers'), $fileName);
            $book->cover_image = 'covers/' . $fileName;
        }

        $book->save();

        return redirect()->route('books.show', $book)->with('success', 'Book updated successfully!');
    }

    public function destroy($id)
    {
        // Only teachers can delete books
        if (auth()->user()->role !== 'teacher') {
            return redirect()->route('dashboard')->with('error', 'Access denied');
        }
        
        try {
            $book = Book::findOrFail($id);
            
            // Only the book owner can delete it
            if ($book->teacher_id !== auth()->id()) {
                return redirect()->route('books.index')->with('error', 'You can only delete your own books');
            }
            
            // Laravel will automatically handle the cascade delete for the pivot table
            // All assignments will be removed when the book is deleted
            $book->delete();
            
            return response()->json([
            'success' => true,
            'message' => 'Book deleted successfully! All assignments have been removed.'
        ]);
            
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return redirect()->route('books.index')->with('error', 'Book not found or already deleted.');
        }
    }
}
