<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrow;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'borrowed_books' => Borrow::where('student_id', auth()->id())
                ->where('status', 'approved')
                ->whereNull('returned_at')
                ->count(),
            'returned_books' => Borrow::where('student_id', auth()->id())
                ->where('status', 'returned')
                ->count(),
            'rejected_books' => Borrow::where('student_id', auth()->id())
                ->where('status', 'rejected')
                ->count(),
        ];

        return view('student.dashboard', compact('stats'));
    }

    public function books()
    {
        $books = Book::where('status', 'available')->paginate(12);
        return view('student.books', compact('books'));
    }

    public function requestBorrow(Request $request, Book $book)
    {
        if ($book->status !== 'available') {
            return redirect()->back()->with('error', 'This book is not available');
        }

        $existingRequest = Borrow::where('book_id', $book->id)
            ->where('student_id', auth()->id()) // Changed from user_id to student_id
            ->whereIn('status', ['pending', 'approved'])
            ->exists();

        if ($existingRequest) {
            return redirect()->back()->with('error', 'You already have a pending or active request for this book');
        }

        Borrow::create([
            'book_id' => $book->id,
            'student_id' => auth()->id(), // Changed from user_id to student_id
            'status' => 'pending',
        ]);

        return redirect()->back()->with('success', 'Borrow request submitted successfully');
    }

    public function myBorrows()
    {
        $borrows = Borrow::where('student_id', auth()->id()) // Changed from user_id to student_id
            ->with('book')
            ->latest()
            ->paginate(10);

        return view('student.my-borrows', compact('borrows'));
    }
}
