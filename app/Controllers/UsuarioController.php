<?php

namespace App\Controllers;
use App\Models\UsuarioModel;
class UsuarioController extends BaseController
{
     public function index(): string
    {
        $usuarios = new UsuarioModel();
        $datos['datos'] = $usuarios->findAll();
        return view('usuarios', $datos);
    }

    public function agregarUsuario(){
        $datos=[
            'usuarios_id'=>$this->request->getPost('txt_id'),
            'usuario'=>$this->request->getPost('txt_usuario'),
            'email'=>$this->request->getPost('txt_correo'),
            'password'=>$this->request->getPost('txt_password'),
            'estado'=>$this->request->getPost('txt_estado'),
            'rol_id'=>$this->request->getPost('txt_rol')
        ];

        $usuario = new UsuarioModel();
        $usuario->insert($datos);
        return $this->index();

    }

    public function eliminar ($id) { 
        $usuario = new UsuarioModel();
        $usuario->delete($id);

        return $this-> index();
    }
     

    public function buscar($codigo){
        $usuario = new UsuarioModel();
        $datos['datos']=$usuario->where(['usuarios_id'=>$codigo])->first();
        return view ('form_modificar_usuario',$datos);


    }

    }