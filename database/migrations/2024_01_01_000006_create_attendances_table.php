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
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('guest_id')->constrained()->onDelete('cascade');
            $table->foreignId('invitation_id')->constrained()->onDelete('cascade');
            $table->foreignId('checked_in_by')->nullable()->constrained('users')->onDelete('set null');
            
            $table->timestamp('checked_in_at');
            $table->string('check_in_method')->default('qr_scan'); // qr_scan, manual
            $table->integer('actual_guests')->default(1); // jumlah tamu yang hadir
            $table->text('notes')->nullable();
            
            $table->timestamps();
            
            // Prevent duplicate check-ins
            $table->unique(['guest_id', 'invitation_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};
