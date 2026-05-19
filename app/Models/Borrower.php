<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Borrower extends Model {
    protected $primaryKey = 'borrower_id';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = ['borrower_id','borrower_names','category','contact_number'];
}
