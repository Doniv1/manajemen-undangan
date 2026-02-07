<?php

namespace Database\Factories;

use App\Models\Invitation;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class InvitationFactory extends Factory
{
    protected $model = Invitation::class;

    public function definition()
    {
        $groom = $this->faker->firstNameMale;
        $bride = $this->faker->firstNameFemale;

        return [
            'slug' => Str::slug("$groom-$bride-" . Str::random(6)),
            'status' => 'published',
            'groom_name' => $groom,
            'groom_father' => $this->faker->name('male'),
            'groom_mother' => $this->faker->name('female'),
            'bride_name' => $bride,
            'bride_father' => $this->faker->name('male'),
            'bride_mother' => $this->faker->name('female'),
            'akad_date' => now()->addMonth(),
            'akad_time_start' => '08:00',
            'akad_time_end' => '10:00',
            'akad_location_name' => 'Masjid Raya',
            'akad_location_address' => $this->faker->address,
            'resepsi_date' => now()->addMonth(),
            'resepsi_time_start' => '11:00',
            'resepsi_time_end' => '13:00',
            'resepsi_location_name' => 'Hotel Mewah',
            'resepsi_location_address' => $this->faker->address,
            'theme_color' => 'blue',
            'font_family' => 'inter',
        ];
    }
}
