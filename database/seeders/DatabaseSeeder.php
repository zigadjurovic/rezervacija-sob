<?php

namespace Database\Seeders;

use App\Models\Guest;
use App\Models\Room;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        $enoposteljna = Room::create(['number' => '101', 'name' => 'Enoposteljna soba', 'capacity' => 1, 'price_per_night' => 45, 'has_balcony' => false]);
        $dvoposteljna = Room::create(['number' => '102', 'name' => 'Dvoposteljna soba', 'capacity' => 2, 'price_per_night' => 70, 'has_balcony' => true]);
        $druzinska = Room::create(['number' => '201', 'name' => 'Družinska soba', 'capacity' => 4, 'price_per_night' => 110, 'has_balcony' => true, 'description' => 'Velika soba z zakonsko posteljo in dvema ležiščema.']);
        $apartma = Room::create(['number' => '301', 'name' => 'Apartma', 'capacity' => 3, 'price_per_night' => 140, 'has_balcony' => true, 'description' => 'Apartma s kuhinjo in pogledom na jezero.']);
        Room::create(['number' => '103', 'name' => 'Dvoposteljna soba', 'capacity' => 2, 'price_per_night' => 65, 'has_balcony' => false]);

        $ana = Guest::create(['first_name' => 'Ana', 'last_name' => 'Novak', 'email' => 'ana.novak@example.com', 'phone' => '041 123 456', 'country' => 'Slovenija']);
        $marko = Guest::create(['first_name' => 'Marko', 'last_name' => 'Horvat', 'email' => 'marko.horvat@example.com', 'country' => 'Hrvaška']);
        $lea = Guest::create(['first_name' => 'Lea', 'last_name' => 'Kranjc', 'email' => 'lea.kranjc@example.com', 'phone' => '031 987 654', 'country' => 'Slovenija']);
        $tom = Guest::create(['first_name' => 'Tom', 'last_name' => 'Müller', 'email' => 'tom.mueller@example.com', 'country' => 'Nemčija']);

        $ana->reservations()->create(['room_id' => $dvoposteljna->id, 'check_in' => '2027-01-10', 'check_out' => '2027-01-13', 'guests_count' => 2, 'is_confirmed' => true]);
        $ana->reservations()->create(['room_id' => $apartma->id, 'check_in' => '2027-03-01', 'check_out' => '2027-03-05', 'guests_count' => 3]);
        $marko->reservations()->create(['room_id' => $druzinska->id, 'check_in' => '2027-01-20', 'check_out' => '2027-01-27', 'guests_count' => 4, 'is_confirmed' => true, 'note' => 'Otroška posteljica.']);
        $lea->reservations()->create(['room_id' => $enoposteljna->id, 'check_in' => '2027-02-02', 'check_out' => '2027-02-04', 'guests_count' => 1, 'is_confirmed' => true]);
        $tom->reservations()->create(['room_id' => $dvoposteljna->id, 'check_in' => '2027-02-14', 'check_out' => '2027-02-16', 'guests_count' => 2]);
    }
}
