<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('books', function (Blueprint $t) {
            $t->string('book_code')->primary();
            $t->string('book_title');
            $t->string('book_author');
            $t->string('book_category');
            $t->string('publisher');
            $t->unsignedInteger('quantity')->default(0);
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('books'); }
};
