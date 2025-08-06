<?php

namespace App\Controllers;

use App\Models\MarcaModel;

class MarcasController extends BaseController
{
    public function index(): string
    {
        $marcas = new MarcaModel();
        $datos['datos'] = $marcas->findAll();
        return view('marcas', $datos);
    }

    public function agregarMarca()
    {
        $marcas = new MarcaModel();

        $datos = [
            'marca_id' => $this->request->getPost('txt_id'),
            'marca'    => $this->request->getPost('txt_marca')
        ];

        $marcas->insert($datos);

        return redirect()->to(base_url('marcas'));
    }
}
