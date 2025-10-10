<?php

namespace App\Controllers;

use App\Models\TareaModel;
use CodeIgniter\RESTful\ResourceController;

class TareaController extends ResourceController
{
    protected $modelName = TareaModel::class;
    protected $format    = 'json';

    // GET /tareas
    public function index()
    {
        // Devuelve todas las tareas registradas
        return $this->respond($this->model->findAll());
    }

    // GET /tareas/{id}
    public function show($id = null)
    {
        $tarea = $this->model->find($id);
        return $tarea
            ? $this->respond($tarea)
            : $this->failNotFound('Tarea no encontrada');
    }

    // POST /tareas
    public function create()
    {
        // Obtiene datos enviados en formato JSON
        $data = $this->request->getJSON(true);

        // Inserta la nueva tarea
        if ($this->model->insert($data)) {
            return $this->respondCreated($data);
        }

        return $this->failValidationErrors($this->model->errors());
    }

    // PUT /tareas/{id}
    public function update($id = null)
    {
        $data = $this->request->getJSON(true);

        // Actualiza la tarea
        if ($this->model->update($id, $data)) {
            return $this->respondUpdated($data);
        }

        return $this->failValidationErrors($this->model->errors());
    }

    // DELETE /tareas/{id}
    public function delete($id = null)
    {
        if ($this->model->delete($id)) {
            return $this->respondDeleted(['id' => $id]);
        }

        return $this->failNotFound('Tarea no encontrada');
    }
}
