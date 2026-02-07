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
        Schema::create('gifts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invitation_id')->constrained()->onDelete('cascade');
            $table->enum('type', ['bank', 'ewallet', 'address'])->default('bank');
            
            // Bank / E-Wallet
            $table->string('bank_name')->nullable(); // BCA, Mandiri, GoPay, OVO, dll
            $table->string('account_number')->nullable();
            $table->string('account_name')->nullable();
            $table->string('logo')->nullable(); // logo bank/ewallet
            
            // Alamat fisik untuk hadiah
            $table->text('address')->nullable();
            
            $table->integer('order')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gifts');
    }
};
