<?php
namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller {
    public function index() { return view('books.index', ['books' => Book::orderBy('book_code')->get()]); }

    public function store(Request $r) {
        $data = $r->validate([
            'book_code'     => ['required','string','max:50','unique:books,book_code'],
            'book_title'    => ['required','string','max:255'],
            'book_author'   => ['required','string','max:255'],
            'book_category' => ['required','string','max:100'],
            'publisher'     => ['required','string','max:255'],
            'quantity'      => ['required','integer','min:0'],
        ]);
        Book::create($data);
        return redirect()->route('books.index')->with('ok','Book added');
    }
}
