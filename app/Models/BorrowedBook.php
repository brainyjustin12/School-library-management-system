<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BorrowedBook extends Model {
    protected $primaryKey = 'borrow_id';
    protected $fillable = ['book_code','borrower_id','borrow_date'];

    public function book()     { return $this->belongsTo(Book::class, 'book_code', 'book_code'); }
    public function borrower() { return $this->belongsTo(Borrower::class, 'borrower_id', 'borrower_id'); }
    public function return()   { return $this->hasOne(ReturnedBook::class, 'borrow_id', 'borrow_id'); }
}
