<?php
namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class ReportController extends Controller {
    public function index() {
        $rows = DB::table('borrowers as br')
            ->join('borrowed_books as bb', 'bb.borrower_id', '=', 'br.borrower_id')
            ->join('books as bk', 'bk.book_code', '=', 'bb.book_code')
            ->leftJoin('returned_books as rb', 'rb.borrow_id', '=', 'bb.borrow_id')
            ->select(
                'br.borrower_names as borrower_name',
                'bk.book_title',
                'bb.borrow_date',
                'rb.return_date'
            )
            ->orderBy('br.borrower_names')
            ->orderByDesc('bb.borrow_date')
            ->get();
        return view('reports.index', ['rows' => $rows]);
    }
}
