<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'year',
        'email',
        'dni',
    ];

    /**
     * Devuelve los nombres de los campos para la tabla
     */
    public static function getLabels(): array
    {
        return [
            'name'  => __('Nombre'),
            'year'  => __('Año'),
            'email' => __('Email'),
            'dni'   => __('DNI'),
        ];
    }
}
