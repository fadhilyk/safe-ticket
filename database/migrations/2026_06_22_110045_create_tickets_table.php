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
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('seller_id')->constrained('users')->onDelete('cascade');
            $table->string('event_name');
            $table->date('event_date');
            $table->string('location');
            $table->decimal('price', 12, 2);
            $table->text('description');
            $table->string('ticket_file');
            $table->enum('status', ['available', 'sold'])->default('available');
            $table->timestamps();
            
            $table->index('seller_id');
            $table->index('status');
            $table->index('event_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
