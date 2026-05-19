<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('borrowed_books', function (Blueprint $t) {
            $t->id('borrow_id');
            $t->string('book_code');
            $t->string('borrower_id');
            $t->date('borrow_date');
            $t->timestamps();
            $t->foreign('book_code')->references('book_code')->on('books')->cascadeOnDelete();
            $t->foreign('borrower_id')->references('borrower_id')->on('borrowers')->cascadeOnDelete();
        });
    }
    public function down(): void { Schema::dropIfExists('borrowed_books'); }
};
