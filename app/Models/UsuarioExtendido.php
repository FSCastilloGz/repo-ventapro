<?php

// app/Models/UsuarioExtendido.php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class UsuarioExtendido extends Authenticatable
{
    protected $permisos = [];

    public function setPermisos(array $permisos)
    {
        $this->permisos = $permisos;
    }

    public function hasPermiso($permiso)
    {
        return in_array($permiso, $this->permisos);
    }
}