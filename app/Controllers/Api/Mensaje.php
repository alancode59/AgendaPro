<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\MensajeModel;

class Mensaje extends BaseController
{
    public function index()
    {
        $model = new MensajeModel();
        $mensaje = $model->first();

        return $this->response->setJSON($mensaje);
    }
}