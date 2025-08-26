<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        DB::table('tempat_wisatas')->insert([
            [
                'nama' => 'Pantai Cermin',
                'deskripsi' => 'Pantai indah dengan pasir putih dan ombak yang tenang.',
                'harga' => 25000,
                'rating' => 5,
                'gambar' => 'https://www.oyorooms.com/travel-guide/id/wp-content/uploads/sites/6/2025/04/beach.jpg',
                'embed' => 'https://www.youtube.com/watch?v=ONmA7IKx9xs',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Air Terjun Sipiso-piso',
                'deskripsi' => 'Air terjun tinggi dengan panorama indah di sekitar Danau Toba.',
                'harga' => 20000,
                'rating' => 5,
                'gambar' => 'https://osccdn.medcom.id/images/content/2022/09/19/3cfc60aed00928b5f7fd57361991a3ed.jpg',
                'embed' => 'https://www.youtube.com/watch?v=4bsitGFYE3s',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Gunung Sibayak',
                'deskripsi' => 'Gunung berapi aktif yang populer untuk pendakian.',
                'harga' => 15000,
                'rating' => 5,
                'gambar' => 'https://www.berastagiadventure.com/wp-content/uploads/2021/12/Berastagi-Adventure-1024x568.jpg',
                'embed' => 'https://www.youtube.com/watch?v=NlC3B01rcrY',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
