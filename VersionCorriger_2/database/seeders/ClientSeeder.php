<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Client;
use App\Models\User;

class ClientSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first();
        if (!$user) {
            return; // Users must be seeded first
        }

        $clients = [
            [
                'phone' => '01020304',
                'nom' => 'Doe',
                'prenom' => 'John',
                'email' => 'john.doe@example.test',
                'genre' => 'M',
                'naissance' => '1990-01-01',
                'lieu' => 'Cotonou',
                'ville' => 'Cotonou',
                'quartier' => 'Zongo',
                'npi' => 'NPI-0001',
                'bgcolor' => '#123456',
            ],
            [
                'phone' => '05060708',
                'nom' => 'Kouassi',
                'prenom' => 'Mireille',
                'email' => 'mireille.k@example.test',
                'genre' => 'F',
                'naissance' => '1993-05-21',
                'lieu' => 'Porto-Novo',
                'ville' => 'Porto-Novo',
                'quartier' => 'Akonaboè',
                'npi' => 'NPI-0002',
                'bgcolor' => '#8e44ad',
            ],
            [
                'phone' => '09101112',
                'nom' => 'Agossou',
                'prenom' => 'Rachid',
                'email' => 'rachid.a@example.test',
                'genre' => 'M',
                'naissance' => '1988-11-10',
                'lieu' => 'Parakou',
                'ville' => 'Parakou',
                'quartier' => 'Zongo',
                'npi' => 'NPI-0003',
                'bgcolor' => '#27ae60',
            ],
            [
                'phone' => '13141516',
                'nom' => 'Mensah',
                'prenom' => 'Akofa',
                'email' => 'akofa.m@example.test',
                'genre' => 'F',
                'naissance' => '1997-03-15',
                'lieu' => 'Abomey-Calavi',
                'ville' => 'Abomey-Calavi',
                'quartier' => 'Godomey',
                'npi' => 'NPI-0004',
                'bgcolor' => '#c0392b',
            ],
            [
                'phone' => '17181920',
                'nom' => 'Sanni',
                'prenom' => 'Oumar',
                'email' => 'oumar.s@example.test',
                'genre' => 'M',
                'naissance' => '1985-09-30',
                'lieu' => 'Bohicon',
                'ville' => 'Bohicon',
                'quartier' => 'Dantokpa',
                'npi' => 'NPI-0005',
                'bgcolor' => '#16a085',
            ],
        ];

        foreach ($clients as $c) {
            Client::firstOrCreate(
                ['phone' => $c['phone']],
                [
                    'nom' => $c['nom'],
                    'prenom' => $c['prenom'],
                    'email' => $c['email'],
                    'genre' => $c['genre'],
                    'naissance' => $c['naissance'],
                    'lieu' => $c['lieu'],
                    'ville' => $c['ville'],
                    'quartier' => $c['quartier'],
                    'npi' => $c['npi'],
                    'password' => Hash::make('password'),
                    'bgcolor' => $c['bgcolor'],
                    'photo' => null,
                    'user_id' => $user->id,
                ]
            );
        }
    }
}
