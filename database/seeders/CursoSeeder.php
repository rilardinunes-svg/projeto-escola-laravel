<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Curso;

class CursoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Curso::insert([
            [
                'nome' => 'Linguagem de Programação',
                'carga_horaria' => 80,
            ],
            [
                'nome' => 'Banco de Dados',
                'carga_horaria' => 60,

            ],
        ]);
    }
}
