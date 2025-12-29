<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('quotes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete(); // Peut être null si visiteur non inscrit
            $table->string('guest_email')->nullable(); // Pour les prospects
            $table->string('abby_quote_id')->nullable(); // ID externe API Abby
            $table->string('reference_number')->unique();
            $table->decimal('total_amount', 10, 2);
            $table->string('status')->default('draft');
            $table->json('configuration_data'); // Les choix du simulateur (JSON complet)
            $table->timestamp('valid_until')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quotes');
    }
};