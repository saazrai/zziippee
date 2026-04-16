<?php

namespace Database\Seeders;

use App\Models\Usage;
use Illuminate\Database\Seeder;

class UsageSeeder extends Seeder
{
     /**
      * Run the database seeds.
      *
      * Inserts default usage types for the polymorphic usage system.
      */
    public function run(): void
     {
         $usages = [
             ['name' => 'free'],
             ['name' => 'knowledge'],
             ['name' => 'exam'],
             ['name' => 'diagnostic'],
             ['name' => 'revision'],
             ['name' => 'premium'],
         ];

         foreach ($usages as $usage) {
             Usage::create($usage);
         }
     }
}
