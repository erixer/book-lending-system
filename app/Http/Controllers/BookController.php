<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class BookController extends Controller
{
    public function index()
    {
       $books = Book::latest()->paginate(10);
       return view('admin.books.index', compact('books'));
    }

    public function create()
    {
        return view('admin.books.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'author' => 'required',
            'publisher' => 'required',
            'isbn' => 'required||unique:books',
            'publication_year' => 'required|integer',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable',
            // 'cover_image' => 'nullable|image', // Simplified for now
        ]);

        $book = Book::create($request->all());

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'create_book',
            'description' => 'Created book: ' . $book->title,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        Alert::success('Success', 'Book added successfully!');
        return redirect()->route('admin.books.index');
    }

    public function edit(Book $book)
    {
        return view('admin.books.edit', compact('book'));
    }

    public function update(Request $request, Book $book)
    {
        $request->validate([
            'title' => 'required',
            'author' => 'required',
            'publisher' => 'required',
            'isbn' => 'required|unique:books,isbn,' . $book->id,
            'publication_year' => 'required|integer',
            'stock' => 'required|integer|min:0',
        ]);
        
        $book->update($request->all());
        
        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'update_book',
            'description' => 'Updated book: ' . $book->title,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        Alert::success('Success', 'Book updated!');
        return redirect()->route('admin.books.index');
    }

    public function destroy(Book $book)
    {
        $book->delete();
        
        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'delete_book',
            'description' => 'Deleted book: ' . $book->title,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);

        Alert::success('Success', 'Book deleted!');
        return redirect()->route('admin.books.index');
    }

    public function studentIndex()
    {
        $books = Book::latest()->paginate(12);
        return view('student.dashboard', compact('books'));
    }
}
