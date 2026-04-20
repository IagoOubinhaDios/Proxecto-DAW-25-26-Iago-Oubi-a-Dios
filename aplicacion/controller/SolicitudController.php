<?php
namespace controller;

use core\Request;
use core\Response;
use model\SolicitudModel;
use model\vo\SolicitudVo;
use Exception;

class SolicitudController
{
    private Request $request;

    public function __construct() {
        $this->request = new Request();
    }

    public function store() {
        try {
            $this->request->validate([
                'id_usuario' => 'required|numeric',
                'id_animal' => 'required|numeric',
                'id_refugio' => 'required|numeric',
                'direccion' => 'required|string'
            ]);
            
            $vo = SolicitudVo::fromArray($this->request->body());
            $solicitud = SolicitudModel::add($vo);
            
            if (!$solicitud) throw new Exception("Error al procesar solicitud");
            Response::json($solicitud->toArray(), 201);
        } catch (\Throwable $th) {
            error_log("SolicitudController->store() " . $th->getMessage());
            Response::serverError();
        }
    }

    public function update(int $id) {
        try {
            $solicitud = SolicitudModel::getById($id);
            if (!$solicitud) {
                Response::notFound();
                return;
            }
            
            $this->request->validate(['estado' => 'required|string']);
            $data = $this->request->body();
            $solicitud->setEstado($data['estado']);
            
            if (!SolicitudModel::update($solicitud)) throw new Exception("Error al actualizar estado");
            Response::json($solicitud->toArray(), 200);
        } catch (\Throwable $th) {
            error_log("SolicitudController->update() " . $th->getMessage());
            Response::serverError();
        }
    }
}