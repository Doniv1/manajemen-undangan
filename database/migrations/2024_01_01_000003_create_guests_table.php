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
        Schema::create('guests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invitation_id')->constrained()->onDelete('cascade');
            $table->foreignId('guest_category_id')->nullable()->constrained()->onDelete('set null');
            
            $table->string('name');
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->string('slug')->unique(); // untuk URL undangan unik
            $table->string('token')->unique(); // untuk QR code
            $table->string('qr_code_path')->nullable(); // path ke file QR code
            
            $table->integer('max_guests')->default(2); // jumlah tamu yang boleh dibawa
            
            // Status
            $table->enum('rsvp_status', ['pending', 'hadir', 'tidak_hadir'])->default('pending');
            $table->integer('confirmed_guests')->default(0); // jumlah tamu yang dikonfirmasi
            $table->timestamp('rsvp_at')->nullable();
            
            // Invitation sent tracking
            $table->timestamp('invitation_sent_at')->nullable();
            $table->string('invitation_sent_via')->nullable(); // whatsapp, email, etc
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('guests');
    }
};
