<?php
namespace App\Http\Controllers;

use App\Models\BorrowedBook;
use App\Models\ReturnedBook;
use Illuminate\Http\Request;

class ReturnedBookController extends Controller {
    public function index() {
        return view('returned.index', [
            'rows'    => ReturnedBook::with('borrow.book','borrow.borrower')->orderByDesc('return_id')->get(),
            // Only borrows that have NOT been returned yet
            'borrows' => BorrowedBook::with('book','borrower')
                            ->whereDoesntHave('return')->orderBy('borrow_id')->get(),
        ]);
    }

    public function store(Request $r) {
        $data = $r->validate([
            'borrow_id'   => ['required','exists:borrowed_books,borrow_id','unique:returned_books,borrow_id'],
            'return_date' => ['required','date'],
        ]);
        ReturnedBook::create($data);
        return redirect()->route('returned.index')->with('ok','Return recorded');
    }

    public function edit($id) {
        $row = ReturnedBook::with('borrow.book','borrow.borrower')->findOrFail($id);
        return view('returned.edit', ['row' => $row]);
    }

    public function update(Request $r, $id) {
        $row = ReturnedBook::findOrFail($id);
        $data = $r->validate(['return_date' => ['required','date']]);
        $row->update($data);
        return redirect()->route('returned.index')->with('ok','Return updated');
    }

    public function destroy($id) {
        ReturnedBook::findOrFail($id)->delete();
        return redirect()->route('returned.index')->with('ok','Return deleted');
    }
}
