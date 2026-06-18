<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Estudante extends Model
{
    protected $fillable = [
        'nome',
        'matricula'
    ];

    public function cursos()
{
    return $this->belongsToMany(Curso::class);
}
}
