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
        Schema::table('book_assignments', function (Blueprint $table) {
            // Drop existing foreign key constraints
            $table->dropForeign(['book_id']);
            $table->dropForeign(['student_id']);
            
            // Add them back with cascade delete
            $table->foreign('book_id')
                  ->references('id')
                  ->on('books')
                  ->onDelete('cascade');
                  
            $table->foreign('student_id')
                  ->references('id')
                  ->on('users')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('book_assignments', function (Blueprint $table) {
            // Drop cascade foreign keys
            $table->dropForeign(['book_id']);
            $table->dropForeign(['student_id']);
            
            // Add them back without cascade
            $table->foreign('book_id')
                  ->references('id')
                  ->on('books');
                  
            $table->foreign('student_id')
                  ->references('id')
                  ->on('users');
        });
    }
};
