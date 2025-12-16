<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrow;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;

class TeacherController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total_books' => Book::count(),
            'borrowed_books' => Borrow::where('status', 'approved')->whereNull('returned_at')->count(),
            'returned_books' => Borrow::where('status', 'returned')->count(),
            'total_students' => User::where('role', 'student')->count(),
            'pending_requests' => Borrow::where('status', 'pending')->count(),
        ];
        
        return view('teacher.dashboard', compact('stats'));
    }

    public function books()
    {
        $search = request('search');
        $books = Book::when($search, function($query) use ($search) {
            $query->where('title', 'like', "%{$search}%")
                  ->orWhere('author', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%");
        })->paginate(15);

        return view('teacher.books', compact('books'));
    }

    public function requestBorrow(Request $request, Book $book)
    {
        if ($book->status !== 'available') {
            return redirect()->back()->with('error', 'This book is not available');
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

        return view('teacher.my-borrows', compact('borrows'));
    }

    public function borrowRequests()
    {
        $requests = Borrow::with(['book', 'student'])
            ->where('status', 'pending')
            ->latest()
            ->paginate(15);

        return view('teacher.requests', compact('requests'));
    }

    public function approveBorrow(Request $request, Borrow $borrow)
    {
        $validated = $request->validate([
            'borrowed_at' => 'required|date',
            'due_date' => 'required|date|after:borrowed_at',
        ]);

        $borrow->update([
            'status' => 'approved',
            'teacher_id' => auth()->id(),
            'borrowed_at' => $validated['borrowed_at'],
            'due_date' => $validated['due_date'],
        ]);

        $borrow->book->update(['status' => 'borrowed']);

        return redirect()->back()->with('success', 'Borrow request approved');
    }

    public function rejectBorrow(Borrow $borrow)
    {
        $borrow->update([
            'status' => 'rejected',
            'teacher_id' => auth()->id(),
        ]);

        return redirect()->back()->with('success', 'Borrow request rejected');
    }

    public function activeBorrows()
    {
        $borrows = Borrow::with(['book', 'student'])
            ->where('status', 'approved')
            ->where('teacher_id', auth()->id()) // Only show borrows approved by this teacher
            ->whereNull('returned_at')
            ->latest()
            ->paginate(15);

        return view('teacher.active-borrows', compact('borrows'));
    }

    public function returnBook(Borrow $borrow)
    {
        $borrow->update([
            'status' => 'returned',
            'returned_at' => now(),
        ]);

        $borrow->book->update(['status' => 'available']);

        return redirect()->back()->with('success', 'Book marked as returned');
    }
}
