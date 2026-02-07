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
        Schema::create('invitations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('slug')->unique();
            $table->enum('status', ['draft', 'published'])->default('draft');
            
            // Informasi Mempelai Pria
            $table->string('groom_name');
            $table->string('groom_father')->nullable();
            $table->string('groom_mother')->nullable();
            $table->string('groom_photo')->nullable();
            $table->string('groom_instagram')->nullable();
            
            // Informasi Mempelai Wanita
            $table->string('bride_name');
            $table->string('bride_father')->nullable();
            $table->string('bride_mother')->nullable();
            $table->string('bride_photo')->nullable();
            $table->string('bride_instagram')->nullable();
            
            // Informasi Acara - Akad
            $table->date('akad_date')->nullable();
            $table->time('akad_time_start')->nullable();
            $table->time('akad_time_end')->nullable();
            $table->string('akad_location_name')->nullable();
            $table->text('akad_location_address')->nullable();
            $table->string('akad_location_maps_url')->nullable();
            $table->text('akad_location_maps_embed')->nullable();
            
            // Informasi Acara - Resepsi
            $table->date('resepsi_date')->nullable();
            $table->time('resepsi_time_start')->nullable();
            $table->time('resepsi_time_end')->nullable();
            $table->string('resepsi_location_name')->nullable();
            $table->text('resepsi_location_address')->nullable();
            $table->string('resepsi_location_maps_url')->nullable();
            $table->text('resepsi_location_maps_embed')->nullable();
            
            // Musik
            $table->string('music_url')->nullable();
            $table->boolean('music_autoplay')->default(true);
            
            // Quote
            $table->text('quote_text')->nullable();
            $table->string('quote_source')->nullable();
            
            // Theme Settings
            $table->string('theme_color')->default('#B76E79');
            $table->string('font_family')->default('Playfair Display');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invitations');
    }
};
