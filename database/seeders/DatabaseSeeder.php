<?php

namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\Gallery;
use App\Models\Gift;
use App\Models\Guest;
use App\Models\GuestCategory;
use App\Models\Invitation;
use App\Models\User;
use App\Models\Wish;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create admin user
        $user = User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
        ]);

        // Create sample invitation
        $invitation = Invitation::create([
            'user_id' => $user->id,
            'slug' => 'ahmad-siti',
            'status' => 'published',
            // Mempelai Pria
            'groom_name' => 'Ahmad Fauzan',
            'groom_father' => 'Bpk. H. Muhammad Ridwan',
            'groom_mother' => 'Ibu Hj. Siti Aminah',
            'groom_instagram' => '@ahmadfauzan',
            // Mempelai Wanita
            'bride_name' => 'Siti Nurhaliza',
            'bride_father' => 'Bpk. H. Abdullah Rahman',
            'bride_mother' => 'Ibu Hj. Fatimah Zahra',
            'bride_instagram' => '@sitinurhaliza',
            // Akad
            'akad_date' => '2026-03-15',
            'akad_time_start' => '08:00',
            'akad_time_end' => '10:00',
            'akad_location_name' => 'Masjid Agung Al-Azhar',
            'akad_location_address' => 'Jl. Sisingamangaraja, Kebayoran Baru, Jakarta Selatan',
            'akad_location_maps_url' => 'https://maps.google.com/?q=Masjid+Agung+Al-Azhar',
            // Resepsi
            'resepsi_date' => '2026-03-15',
            'resepsi_time_start' => '11:00',
            'resepsi_time_end' => '14:00',
            'resepsi_location_name' => 'Grand Ballroom Hotel Mulia',
            'resepsi_location_address' => 'Jl. Asia Afrika, Senayan, Jakarta Selatan',
            'resepsi_location_maps_url' => 'https://maps.google.com/?q=Hotel+Mulia+Senayan',
            // Musik & Quote
            'quote_text' => 'Dan di antara tanda-tanda kekuasaan-Nya ialah Dia menciptakan untukmu pasangan-pasangan dari jenismu sendiri, supaya kamu cenderung dan merasa tenteram kepadanya.',
            'quote_source' => 'QS. Ar-Rum: 21',
            // Theme
            'theme_color' => '#B76E79',
            'font_family' => 'Playfair Display',
        ]);

        // Create guest categories
        $categoryKeluarga = GuestCategory::create([
            'invitation_id' => $invitation->id,
            'name' => 'Keluarga',
            'color' => '#EF4444',
            'order' => 1,
        ]);

        $categoryTeman = GuestCategory::create([
            'invitation_id' => $invitation->id,
            'name' => 'Teman',
            'color' => '#3B82F6',
            'order' => 2,
        ]);

        $categoryRekan = GuestCategory::create([
            'invitation_id' => $invitation->id,
            'name' => 'Rekan Kerja',
            'color' => '#10B981',
            'order' => 3,
        ]);

        // Create sample guests
        $guests = [
            ['name' => 'Budi Santoso', 'phone' => '081234567890', 'category' => $categoryKeluarga],
            ['name' => 'Dewi Lestari', 'phone' => '081234567891', 'category' => $categoryKeluarga],
            ['name' => 'Andi Pratama', 'phone' => '081234567892', 'category' => $categoryTeman],
            ['name' => 'Rina Wulandari', 'phone' => '081234567893', 'category' => $categoryTeman],
            ['name' => 'Hendra Wijaya', 'phone' => '081234567894', 'category' => $categoryRekan],
        ];

        foreach ($guests as $guestData) {
            Guest::create([
                'invitation_id' => $invitation->id,
                'guest_category_id' => $guestData['category']->id,
                'name' => $guestData['name'],
                'phone' => $guestData['phone'],
            ]);
        }

        // Create sample gifts
        Gift::create([
            'invitation_id' => $invitation->id,
            'type' => 'bank',
            'bank_name' => 'BCA',
            'account_number' => '1234567890',
            'account_name' => 'Ahmad Fauzan',
            'order' => 1,
        ]);

        Gift::create([
            'invitation_id' => $invitation->id,
            'type' => 'bank',
            'bank_name' => 'Mandiri',
            'account_number' => '0987654321',
            'account_name' => 'Siti Nurhaliza',
            'order' => 2,
        ]);

        Gift::create([
            'invitation_id' => $invitation->id,
            'type' => 'address',
            'address' => 'Jl. Kebon Jeruk No. 123, RT 05/RW 08, Kebon Jeruk, Jakarta Barat 11530',
            'order' => 3,
        ]);

        // Create sample wish
        Wish::create([
            'invitation_id' => $invitation->id,
            'name' => 'Budi Santoso',
            'message' => 'Selamat menempuh hidup baru! Semoga menjadi keluarga yang sakinah, mawaddah, warahmah. Aamiin.',
            'is_approved' => true,
        ]);

        $this->command->info('Database seeded successfully!');
        $this->command->info('Login credentials: admin@example.com / password');
    }
}
