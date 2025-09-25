<?php

namespace App\Controllers;

use App\Models\UsuarioModel;
use CodeIgniter\RESTful\ResourceController;

class UsuarioController extends ResourceController
{
    protected $modelName = UsuarioModel::class;
    protected $format    = 'json';

    // GET /usuarios
    public function index()
    {
        return $this->respond($this->model->findAll());
    }

    // GET /usuarios/{id}
    public function show($id = null)
    {
        $usuario = $this->model->find($id);
        return $usuario ? $this->respond($usuario) : $this->failNotFound('Usuario no encontrado');
    }

    // POST /usuarios
    public function create()
    {
        $data = $this->request->getJSON(true);
        if ($this->model->insert($data)) {
            return $this->respondCreated($data);
        }
        return $this->failValidationErrors($this->model->errors());
    }

    // PUT /usuarios/{id}
    public function update($id = null)
    {
        $data = $this->request->getJSON(true);
        if ($this->model->update($id, $data)) {
            return $this->respondUpdated($data);
        }
        return $this->failValidationErrors($this->model->errors());
    }

    // DELETE /usuarios/{id}
    public function delete($id = null)
    {
        if ($this->model->delete($id)) {
            return $this->respondDeleted(['id' => $id]);
        }
        return $this->failNotFound('Usuario no encontrado');
    }
}
