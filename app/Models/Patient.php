<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Traits\HasRoles;


class patient extends Model
{
    use HasFactory, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'cedula', 'nombre_paciente', 'telefono', 'direccion', 'email'
    ];

    // Relación Uno a Uno: Un paciente TIENE UN perfil
    public function profile()
    {
        return $this->hasOne(Profile::class);
    }

    

}

