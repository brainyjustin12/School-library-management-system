<?php
namespace App\Http\Controllers;

use App\Models\Borrower;
use Illuminate\Http\Request;

class BorrowerController extends Controller {
    public function index() { return view('borrowers.index', ['borrowers' => Borrower::orderBy('borrower_id')->get()]); }

    public function store(Request $r) {
        $data = $r->validate([
            'borrower_id'    => ['required','string','max:50','unique:borrowers,borrower_id'],
            'borrower_names' => ['required','string','max:255'],
            'category'       => ['required','string','max:100'],
            'contact_number' => ['required','string','max:30'],
        ]);
        Borrower::create($data);
        return redirect()->route('borrowers.index')->with('ok','Borrower added');
    }
}
