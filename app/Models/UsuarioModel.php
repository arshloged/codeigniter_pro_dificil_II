<?php
namespace App\Models;
use CodeIgniter\Model;
class UsuarioModel extends Model
{
    protected $table         = 'usuarios';
    protected $primarKey = "usuario_id";
    protected $allowedFields = [
        'usuarios_id', 
        'usuario', 
        'email',
        'password',
        'estado',
        'rol_id'
    ];  
    //protected $returnType    = \App\Entities\User::class;
    //protected $useTimestamps = true;
}