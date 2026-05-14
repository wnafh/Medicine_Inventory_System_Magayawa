<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('medicines', function (Blueprint $table) {
            $table->id();
            $table->string('medicine_name');
            $table->string('generic_name');
            
            $table->enum('category', [
                'Antibiotic',
                'Analgesic', 
                'Antihistamine',
                'Vitamin',
                'Antidepressant',
                'Antiviral',
                'Other'
            ])->default('Other');
            
            $table->integer('quantity')->default(0);
            $table->date('expiration_date');
            $table->decimal('price', 10, 2);
            
            $table->enum('status', [
                'Available',
                'Low Stock',
                'Out of Stock',
                'Expired',
                'Discontinued'
            ])->default('Available');
            
            $table->timestamps();
            
            $table->index('category');
            $table->index('status');
            $table->index('expiration_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('medicines');
    }
};