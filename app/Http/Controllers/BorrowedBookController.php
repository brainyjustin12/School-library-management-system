<?php
namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrower;
use App\Models\BorrowedBook;
use Illuminate\Http\Request;

class BorrowedBookController extends Controller {
    public function index() {
        return view('borrowed.index', [
            'rows'      => BorrowedBook::with(['book','borrower'])->orderByDesc('borrow_id')->get(),
            'books'     => Book::orderBy('book_title')->get(),
            'borrowers' => Borrower::orderBy('borrower_names')->get(),
        ]);
    }

    public function store(Request $r) {
        $data = $r->validate([
            'book_code'   => ['required','exists:books,book_code'],
            'borrower_id' => ['required','exists:borrowers,borrower_id'],
            'borrow_date' => ['required','date'],
        ]);
        BorrowedBook::create($data);
        return redirect()->route('borrowed.index')->with('ok','Borrow recorded');
    }
}
