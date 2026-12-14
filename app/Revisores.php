<?php

namespace App;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Revisores extends Authenticatable
{
    use Notifiable;

    protected $guard = 'revisor';
    protected $table = 'revisores';
    protected $primaryKey = 'id';

        /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'nombre', 'apellido_paterno', 'apellido_materno', 'correo', 'contrasena', 'rol',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'contrasena', 'remember_token',
    ];

    public function getAuthPassword(){       
        return $this->contrasena;     
    }

    public function esAdministrador(): bool
    {
        return strcasecmp((string) $this->rol, 'Administrador') === 0;
    }

    public function esRevisor(): bool
    {
        return strcasecmp((string) $this->rol, 'Revisor') === 0;
    }

    public function esCredencializacion(): bool
    {
        return in_array(mb_strtolower((string) $this->rol), ['credencializacion', 'credencialización', 'visualizador'], true);
    }

    public function etiquetaRol(): string
    {
        if ($this->esAdministrador()) {
            return 'Administrador';
        }
        if ($this->esCredencializacion()) {
            return 'Credencialización';
        }
        return 'Revisor';
    }
    
    public function validaciones(){
        return $this->belongsTo(Validaciones::class);
    }

}
