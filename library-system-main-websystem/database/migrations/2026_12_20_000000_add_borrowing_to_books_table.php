<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->foreignId('borrowed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
            $table->timestamp('borrowed_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->dropConstrainedForeignId('borrowed_by');
            $table->dropColumn('borrowed_at');
        });
    }
};
