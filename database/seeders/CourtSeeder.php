<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Court;

class CourtSeeder extends Seeder
{
    public function run(): void
    {
        $courts = [
            [
                'name' => 'Lapangan Basket Utama',
                'type' => 'Basket',
                'price' => 150000,
                'description' => 'Lapangan basket standar internasional dengan lantai kayu',
            ],
            [
                'name' => 'Lapangan Voli Indoor',
                'type' => 'Volly',
                'price' => 100000,
                'description' => 'Lapangan voli indoor dengan net standar',
            ],
            [
                'name' => 'Lapangan Badminton A',
                'type' => 'Badminton',
                'price' => 80000,
                'description' => 'Lapangan badminton dengan pencahayaan LED',
            ],
            [
                'name' => 'Lapangan Basket Mini',
                'type' => 'Basket',
                'price' => 120000,
                'description' => 'Lapangan basket untuk latihan',
            ],
        ];

        foreach ($courts as $court) {
            Court::create($court);
        }
    }
}