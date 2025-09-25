<?php

namespace App\Controllers;

use App\Models\TareaModel;
use CodeIgniter\RESTful\ResourceController;

class TareaController extends ResourceController
{
    // Asignamos el modelo que usaremos
    protected $modelName = TareaModel::class;

    // Definimos el formato de respuesta por defecto
    protected $format    = 'json';

    /**
     * GET /tareas
     * Retorna todas las tareas
     */
    public function index()
    {
        return $this->respond($this->model->findAll());
    }

    /**
     * GET /tareas/{id}
     * Retorna una tarea específica por ID
     */
    public function show($id = null)
    {
        $tarea = $this->model->find($id);
        return $tarea
            ? $this->respond($tarea)
            : $this->failNotFound('Tarea no encontrada');
    }

    /**
     * POST /tareas
     * Crea una nueva tarea
     */
    public function create()
    {
        $data = $this->request->getJSON(true); // Recibe datos JSON
        if ($this->model->insert($data)) {
            return $this->respondCreated($data);
        }
        return $this->failValidationErrors($this->model->errors());
    }

    /**
     * PUT /tareas/{id}
     * Actualiza una tarea existente
     */
    public function update($id = null)
    {
        $data = $this->request->getJSON(true);
        if ($this->model->update($id, $data)) {
            return $this->respondUpdated($data);
        }
        return $this->failValidationErrors($this->model->errors());
    }

    /**
     * DELETE /tareas/{id}
     * Elimina una tarea
     */
    public function delete($id = null)
    {
        if ($this->model->delete($id)) {
            return $this->respondDeleted(['id' => $id]);
        }
        return $this->failNotFound('Tarea no encontrada');
    }
}
