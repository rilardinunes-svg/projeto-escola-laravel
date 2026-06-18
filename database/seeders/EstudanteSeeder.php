<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Estudante;


class EstudanteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Estudante::insert([
            [
                'nome' => 'João',
                'matricula' => '2026001',

            ],
            [
                'nome' => 'Maria',
                'matricula' => '2026002',

            ],
            [
                'nome' => 'Pedro',
                'matricula' => '2026003',

            ],
        ]);
    }
}
