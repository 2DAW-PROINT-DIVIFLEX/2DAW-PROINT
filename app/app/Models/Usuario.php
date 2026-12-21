<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UsuarioFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Table('usuarios')]
#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class Usuario extends Authenticatable
{
    /** @use HasFactory<UsuarioFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }


    public function cuentasSociales(): HasMany
    {
        return $this->hasMany(CuentaSocial::class,'usuario_id');
    }


    public function grupos(): BelongsToMany
    {
        return $this->belongsToMany(
            Grupo::class,
            'grupo_usuario',
            'usuario_id',
            'grupo_id'
        )
        ->withPivot('rol')  // ESTO ES PARA LA RELACIÓN, EL ROL QUE TIENE EL USUARIO
        ->withTimestamps();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(Usuario::class);
    }

    public function pagosRealizados(): HasMany
    {
        return $this->hasMany(Pago::class,'pagador_id');
    }

     public function pagosRecibidos(): HasMany
    {
        return $this->hasMany(Pago::class,'receptor_id');
    }
}

