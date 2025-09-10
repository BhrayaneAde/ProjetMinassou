<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserTable extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        User::firstOrCreate(
            ["email" => "superadmin@assurzen.com"],
            [
                "nom"=>"superAdmin",
                "prenom"=>"superAdmin",
                "genre"=>"M",
                "role"=>"superadmin",
                "phone"=>"63000000",
                "password"=>Hash::make('superadmin123'),
                "bgcolor"=>"#67761D",
                "status"=>true,
            ]
        );

        User::firstOrCreate(
            ["email" => "admin@assurzen.com"],
            [
                "nom"=>"admin",
                "prenom"=>"admin",
                "genre"=>"M",
                "role"=>"administrateur",
                "phone"=>"61000000",
                "password"=>Hash::make('admin123'),
                "bgcolor"=>"#56650C",
                "status"=>true,
            ]
        );

        User::firstOrCreate(
            ["email" => "commerciale@assurzen.com"],
            [
                "nom"=>"commercial",
                "prenom"=>"commercial",
                "genre"=>"M",
                "role"=>"commerciale",
                "phone"=>"62000000",
                "password"=>Hash::make('commerciale123'),
                "bgcolor"=>"#53D1F0",
                "status"=>true,
            ]
        );
    }
}
