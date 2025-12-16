<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

// Redirect root to login
Route::get('/', function () {
    return redirect()->route('login');
});

// Dashboard route - redirect to role-specific dashboard
Route::get('/dashboard', function () {
    $user = auth()->user();
    
    if ($user->role === 'admin') {
        return redirect()->route('admin.dashboard');
    } elseif ($user->role === 'teacher') {
        return redirect()->route('teacher.dashboard');
    } elseif ($user->role === 'student') {
        return redirect()->route('student.dashboard');
    }
    
    return redirect()->route('login');
})->middleware(['auth'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin Routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    
    // Book routes
    Route::get('/books', [AdminController::class, 'books'])->name('books.index');
    Route::get('/books/create', [AdminController::class, 'createBook'])->name('books.create');
    Route::post('/books', [AdminController::class, 'storeBook'])->name('books.store');
    Route::get('/books/{book}/edit', [AdminController::class, 'editBook'])->name('books.edit');
    Route::put('/books/{book}', [AdminController::class, 'updateBook'])->name('books.update');
    Route::delete('/books/{book}', [AdminController::class, 'deleteBook'])->name('books.destroy');
    Route::delete('/books/{book}/delete', [AdminController::class, 'deleteBook'])->name('books.delete');
    
    // User routes
    Route::get('/users', [AdminController::class, 'users'])->name('users.index');
    Route::get('/users/create', [AdminController::class, 'createUser'])->name('users.create');
    Route::post('/users', [AdminController::class, 'storeUser'])->name('users.store');
    Route::get('/users/{user}/edit', [AdminController::class, 'editUser'])->name('users.edit');
    Route::put('/users/{user}', [AdminController::class, 'updateUser'])->name('users.update');
    Route::delete('/users/{user}', [AdminController::class, 'deleteUser'])->name('users.destroy');
    Route::delete('/users/{user}/delete', [AdminController::class, 'deleteUser'])->name('users.delete');
    
    // Student routes
    Route::get('/students', [AdminController::class, 'students'])->name('students.index');
    Route::post('/students', [AdminController::class, 'storeStudent'])->name('students.store');
    Route::get('/students/{student}/edit', [AdminController::class, 'editStudent'])->name('students.edit');
    Route::put('/students/{student}', [AdminController::class, 'updateStudent'])->name('students.update');
    Route::delete('/students/{student}', [AdminController::class, 'deleteStudent'])->name('students.destroy');
    
    // Teacher routes
    Route::get('/teachers', [AdminController::class, 'teachers'])->name('teachers.index');
    Route::post('/teachers', [AdminController::class, 'storeTeacher'])->name('teachers.store');
    Route::get('/teachers/{teacher}/edit', [AdminController::class, 'editTeacher'])->name('teachers.edit');
    Route::put('/teachers/{teacher}', [AdminController::class, 'updateTeacher'])->name('teachers.update');
    Route::delete('/teachers/{teacher}', [AdminController::class, 'deleteTeacher'])->name('teachers.destroy');
    
    // Borrow routes
    Route::get('/borrows', [AdminController::class, 'borrowRecords'])->name('borrows.index');
    Route::put('/borrows/{borrow}/approve', [AdminController::class, 'approveBorrow'])->name('borrows.approve');
    Route::put('/borrows/{borrow}/reject', [AdminController::class, 'rejectBorrow'])->name('borrows.reject');
    Route::put('/borrows/{borrow}/return', [AdminController::class, 'markAsReturned'])->name('borrows.return');
});

// Teacher Routes
Route::middleware(['auth', 'role:teacher'])->prefix('teacher')->name('teacher.')->group(function () {
    Route::get('/dashboard', [TeacherController::class, 'dashboard'])->name('dashboard');
    Route::get('/books', [TeacherController::class, 'books'])->name('books');
    Route::post('/books/{book}/request', [TeacherController::class, 'requestBorrow'])->name('books.request');
    Route::get('/my-borrows', [TeacherController::class, 'myBorrows'])->name('my-borrows');
    Route::get('/requests', [TeacherController::class, 'borrowRequests'])->name('requests.index');
    Route::post('/requests/{borrow}/approve', [TeacherController::class, 'approveBorrow'])->name('requests.approve');
    Route::post('/requests/{borrow}/reject', [TeacherController::class, 'rejectBorrow'])->name('requests.reject');
    Route::get('/active-borrows', [TeacherController::class, 'activeBorrows'])->name('borrows.index');
    Route::post('/borrows/{borrow}/return', [TeacherController::class, 'returnBook'])->name('borrows.return');
});

// Student Routes
Route::middleware(['auth', 'role:student'])->prefix('student')->name('student.')->group(function () {
    Route::get('/dashboard', [StudentController::class, 'dashboard'])->name('dashboard');
    Route::get('/books', [StudentController::class, 'books'])->name('books');
    Route::post('/books/{book}/request', [StudentController::class, 'requestBorrow'])->name('books.request');
    Route::get('/my-borrows', [StudentController::class, 'myBorrows'])->name('my-borrows');
});

require __DIR__.'/auth.php';
