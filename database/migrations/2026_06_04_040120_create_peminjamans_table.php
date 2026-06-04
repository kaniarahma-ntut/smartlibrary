<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
Schema::create('peminjamans', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained()->onDelete('cascade');
    $table->foreignId('book_item_id')->constrained()->onDelete('cascade');
    $table->enum('status_peminjaman', ['dipinjam', 'validasi pengembalian', 'dikembalikan'])->default('dipinjam');
    $table->timestamp('created_at')->useCurrent(); // tgl_pinjam
    $table->timestamp('due_at')->nullable();
    $table->timestamp('requested_return_at')->nullable();
    $table->timestamp('returned_at')->nullable();
    // $table->timestamps(); // optional extra timestamps if needed
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('peminjamans');
    }
};
