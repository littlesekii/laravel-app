<?php

namespace Database\Seeders;

use App\Models\ManyToOne;
use App\Models\OneToMany;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class OneToManySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        OneToMany::factory()
            ->count(3)
            ->has(ManyToOne::factory()->count(5), 'manyToOne')
            ->create();
    }
}
