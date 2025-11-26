<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $datosUser = [
            [ //GAC
                'data' => [
                    'nombre1' => 'Guillermo',
                    'apellido1' => 'Centeno',
                    'usuario' => 'administrador',
                    // 'email' => 'centenog@solutionsglobal.com',
                    'password' => Hash::make('132632'),
                ],
                'role' => User::ROLE_ADMIN
            ],
            [ // operador
                'data' => [
                    'nombre1' => 'operador',
                    // 'apellido1' => ' ',
                    'usuario' => 'operador',
                    // 'email' => 'operador@solutionsglobal.com',
                    'password' => Hash::make('gecl'),

                    'created_by' => 1,
                    'updated_by' => 1,
                ],
                'role' => User::ROLE_OPERADOR
            ],
            [ // consultor
                'data' => [
                    'nombre1' => 'consultor',
                    // 'apellido1' => ' ',
                    'usuario' => 'consultor',
                    // 'email' => 'consultor@solutionsglobal.com',
                    'password' => Hash::make('gecl'),

                    'created_by' => 1,
                    'updated_by' => 1,
                ],
                'role' => User::ROLE_CONSULTOR
            ],
        ];

        foreach ($datosUser as $user) {
            User::create($user['data']);
        }

        ////////// roles ////////////////
        $users = User::all();

        foreach ($users as $user) {
            $user->assignRole($datosUser[$user->id - 1]['role']);
        }

    }
}
