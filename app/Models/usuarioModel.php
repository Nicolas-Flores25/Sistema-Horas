<?php

namespace App\Models;

use CodeIgniter\Model;

class UsuarioModel extends Model
{
    // Indico la tabla de la base de datos que voy a manejar
    protected $table = 'usuarios';

    // La columna que identifica cada registro de manera única
    protected $primaryKey = 'id';

    // Campos que puedo insertar o actualizar desde este modelo
    protected $allowedFields = [
        'nombre',
        'email',
        'password'
    ];

    // Le digo a CI que maneje automáticamente created_at y updated_at
    protected $useTimestamps = true;
    protected $createdField  = 'created_at'; // Nombre de la columna creada automáticamente
    protected $updatedField  = 'updated_at'; // Nombre de la columna actualizada automáticamente

    // Reglas de validación antes de insertar o actualizar datos
    protected $validationRules = [
        'nombre'   => 'required|min_length[3]|max_length[100]', // obligatorio, mínimo 3 y máximo 100 caracteres
        'email'    => 'required|valid_email|is_unique[usuarios.email]', // obligatorio, formato válido y único
        'password' => 'required|min_length[6]' // obligatorio, mínimo 6 caracteres
    ];

    // Mensajes personalizados para las validaciones
    protected $validationMessages = [
        'email' => [
            'is_unique' => 'El correo ya está registrado.' // si alguien intenta registrar un email que ya existe
        ]
    ];
}
