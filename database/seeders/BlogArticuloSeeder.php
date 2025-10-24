<?php

namespace Database\Seeders;

use App\Models\BlogArticulo;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BlogArticuloSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        BlogArticulo::factory()->count(10)->create();
    }
}
