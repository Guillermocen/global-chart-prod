<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // \App\Models\User::factory(10)->create();

        $this->call([

                // GerenciaSeeder::class,
            RolesAndPermissionsSeeder::class,
            UserSeeder::class,

            DivDisMacPozSeeder::class,
            TaladroSeeder::class,
            ServicioSeeder::class,


            //RegistroPozoSeeder::class,
            //RegistroTaladroSeeder::class,
        ]);
    }
}
