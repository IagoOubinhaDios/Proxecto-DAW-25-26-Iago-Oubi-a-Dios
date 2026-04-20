<?php
namespace controller;

use core\Request;
use core\Response;
use model\MensajeModel;
use model\vo\MensajeVo;
use Exception;

class MensajeController
{
    private Request $request;

    public function __construct() {
        $this->request = new Request();
    }

    public function index_refugio(int $idRefugio) {
        try {
            $mensajes = MensajeModel::getByRefugio($idRefugio);
            $json = array_map(fn($m) => $m->toArray(), $mensajes);
            Response::json($json, 200);
        } catch (\Throwable $th) {
            error_log("MensajeController->index_refugio() " . $th->getMessage());
            Response::serverError();
        }
    }

    public function store() {
        try {
            $this->request->validate([
                'contenido' => 'required|string',
                'id_usuario' => 'required|numeric',
                'id_refugio' => 'required|numeric'
            ]);
            $data = $this->request->body();
            $mensaje = MensajeModel::add(MensajeVo::fromArray($data));
            if (!$mensaje) throw new Exception("Error al enviar mensaje");
            Response::json($mensaje->toArray(), 201);
        } catch (\Throwable $th) {
            error_log("MensajeController->store() " . $th->getMessage());
            Response::serverError();
        }
    }
}