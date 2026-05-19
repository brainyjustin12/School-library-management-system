<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('returned_books', function (Blueprint $t) {
            $t->id('return_id');
            // links to a previous borrow -> guarantees same book + same borrower
            $t->unsignedBigInteger('borrow_id');
            $t->date('return_date');
            $t->timestamps();
            $t->foreign('borrow_id')->references('borrow_id')->on('borrowed_books')->cascadeOnDelete();
        });
    }
    public function down(): void { Schema::dropIfExists('returned_books'); }
};
