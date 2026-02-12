<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\Book;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class LoanController extends Controller
{
    public function store(Request $request)
    {
        $request->validate(['book_id' => 'required|exists:books,id']);
        
        $book = Book::find($request->book_id);
        if ($book->stock < 1) {
            Alert::error('Error', 'Book is out of stock!');
            return back();
        }

        // Check if user already borrowed this book and hasn't returned it
        $existingLoan = Loan::where('user_id', auth()->id())
            ->where('book_id', $book->id)
            ->whereIn('status', ['pending', 'approved'])
            ->exists();
            
        if ($existingLoan) {
            Alert::error('Error', 'You already have an active loan for this book.');
            return back();
        }

        Loan::create([
            'user_id' => auth()->id(),
            'book_id' => $request->book_id,
            'loan_date' => now(),
            'status' => 'pending',
        ]);

        Alert::success('Success', 'Loan request submitted!');
        return back();
    }

    public function adminIndex()
    {
        $loans = Loan::with(['user', 'book'])->latest()->paginate(10);
        return view('admin.loans.index', compact('loans'));
    }

    public function myLoans()
    {
        $loans = Loan::with('book')->where('user_id', auth()->id())->latest()->paginate(10);
        return view('student.loans', compact('loans'));
    }
    
    public function approve(Loan $loan)
    {
        if ($loan->book->stock < 1) {
            Alert::error('Error', 'Book stock is insufficient!');
            return back();
        }

        $loan->update([
            'status' => 'approved',
            'return_date' => now()->addDays(7), // 7 days loan period
        ]);
        
        $loan->book->decrement('stock');

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'approve_loan',
            'description' => 'Approved loan for user: ' . $loan->user->name,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);

        Alert::success('Success', 'Loan approved!');
        return back();
    }

    public function reject(Loan $loan)
    {
        $loan->update(['status' => 'rejected']);
        
        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'reject_loan',
            'description' => 'Rejected loan for user: ' . $loan->user->name,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);

        Alert::success('Success', 'Loan rejected!');
        return back();
    }

    public function markReturned(Loan $loan)
    {
        $loan->update([
            'status' => 'returned',
            'actual_return_date' => now(),
        ]);
        
        $loan->book->increment('stock');

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'return_loan',
            'description' => 'Marked loan returned for user: ' . $loan->user->name,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);

        Alert::success('Success', 'Book returned!');
        return back();
    }
    
    public function adminCreate()
    {
        $users = \App\Models\User::where('role', 'mahasiswa')->get();
        $books = Book::where('stock', '>', 0)->get();
        return view('admin.loans.create', compact('users', 'books'));
    }

    public function adminStore(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'book_id' => 'required|exists:books,id',
        ]);

        $book = Book::find($request->book_id);
        
        if ($book->stock < 1) {
            Alert::error('Error', 'Book is out of stock!');
            return back();
        }

        $existingLoan = Loan::where('user_id', $request->user_id)
            ->where('book_id', $book->id)
            ->whereIn('status', ['pending', 'approved'])
            ->exists();
            
        if ($existingLoan) {
            Alert::error('Error', 'This user already has an active loan for this book.');
            return back();
        }

        Loan::create([
            'user_id' => $request->user_id,
            'book_id' => $request->book_id,
            'loan_date' => now(),
            'status' => 'approved', // Admin creates -> auto approved
            'return_date' => now()->addDays(7),
        ]);
        
        $book->decrement('stock');

        $user = \App\Models\User::find($request->user_id);
        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'create_loan',
            'description' => 'Created loan for user: ' . $user->name . ' - Book: ' . $book->title,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        Alert::success('Success', 'Loan created successfully!');
        return redirect()->route('admin.loans.index');
    }
}
