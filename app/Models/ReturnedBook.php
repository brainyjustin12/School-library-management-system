<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReturnedBook extends Model {
    protected $primaryKey = 'return_id';
    protected $fillable = ['borrow_id','return_date'];

    public function borrow() { return $this->belongsTo(BorrowedBook::class, 'borrow_id', 'borrow_id'); }
}
