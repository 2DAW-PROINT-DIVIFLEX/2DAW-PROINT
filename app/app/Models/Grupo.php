<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

// Para que coja el nombre en español, posiblemente se cambiará a inglés
#[Table('grupos')]
#[Fillable(['nombre', 'max_integrantes','image_path'])]
class Grupo extends Model
{
    public function usuarios(): BelongsToMany
    {
        return $this->belongsToMany(
            Usuario::class,
            'grupo_usuario',
            'id_grupo',
            'id_usuario'
        )
        ->withPivot('rol')  // ESTO ES PARA LA RELACIÓN, EL ROL QUE TIENE EL USUARIO
        ->withTimestamps();
    }
}
