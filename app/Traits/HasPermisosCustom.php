<?php

namespace App\Traits;

trait HasPermisosCustom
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
