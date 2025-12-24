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
        Schema::create('quotations', function (Blueprint $table) {
            $table->id();
            $table->string('quote_number')->unique();
            $table->foreignId('agent_id')->constrained()->onDelete('cascade');
            $table->string('customer_name')->nullable();
            $table->integer('pax_adults')->default(1);
            $table->integer('pax_children')->default(0);
            $table->date('arrival_date')->nullable();
            $table->date('departure_date')->nullable();
            $table->string('status')->default('draft'); // draft, sent, accepted, rejected, converted
            $table->decimal('total_price', 10, 2)->nullable();
            $table->string('currency')->default('USD');
            $table->text('remarks')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('quotations');
    }
};
