<?php

namespace App\Models;

use CodeIgniter\Model;

class DatoUsuarioModel extends Model
{
    protected $table            = 'dato_usuario';
    protected $primaryKey       = 'id_trabajadores';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    
    protected $allowedFields    = [
        'nombre', 
        'apellido_paterno', 
        'apellido_materno', 
        'fecha_nacimiento', 
        'created', 
        'email', 
        'usuario_id_usuarios', 
        'usuario_trabajadores_idtrabajadores'
    ];
}