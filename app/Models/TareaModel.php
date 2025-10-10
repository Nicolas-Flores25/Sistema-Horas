<?php

namespace App\Models;

use CodeIgniter\Model;

class TareaModel extends Model
{
    // Nombre de la tabla en la base de datos
    protected $table = 'tareas';

    // Clave primaria
    protected $primaryKey = 'id';

    // Campos permitidos para insertar o actualizar
    protected $allowedFields = ['usuario_id', 'titulo', 'descripcion', 'estado', 'fecha_limite'];

    // Activar timestamps automáticos (created_at, updated_at)
    protected $useTimestamps = true;

    // Formato de fechas
    protected $dateFormat = 'datetime';
}
