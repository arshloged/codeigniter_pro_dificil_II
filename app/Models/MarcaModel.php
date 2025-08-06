<?php
namespace App\Models;
use CodeIgniter\Model;
class MarcaModel extends Model
{
    protected $table         = 'marcas';
    protected $primarKey = "marca_id";
    protected $allowedFields = [
        'marca_id', 
        'marca', 
       
    ];  
    //protected $returnType    = \App\Entities\User::class;
    //protected $useTimestamps = true;
}