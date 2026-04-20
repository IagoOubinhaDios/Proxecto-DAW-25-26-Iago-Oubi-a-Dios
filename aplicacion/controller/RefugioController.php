<?php
namespace controller;

use core\Request;
use core\Response;
use model\RefugioModel;
use model\vo\RefugioVo;
use Exception;

class RefugioController
{
    private Request $request;

    public function __construct() {
        $this->request = new Request();
    }

    public function index() {
        try {
            $refugios = RefugioModel::getFilter();
            Response::json(array_map(fn($r) => $r->toArray(), $refugios), 200);
        } catch (\Throwable $th) {
            error_log("RefugioController->index() " . $th->getMessage());
            Response::serverError();
        }
    }

    public function show(int $id) {
        try {
            $refugio = RefugioModel::getById($id);
            if (!$refugio) {
                Response::notFound();
                return;
            }
            Response::json($refugio->toArray(), 200);
        } catch (\Throwable $th) {
            error_log("RefugioController->show() " . $th->getMessage());
            Response::serverError();
        }
    }

    public function update(int $id) {
        try {
            $refugio = RefugioModel::getById($id);
            if (!$refugio) {
                Response::notFound();
                return;
            }
            $this->request->validate([
                'nombre' => 'required|string',
                'direccion' => 'required|string'
            ]);
            $refugio->updateVoParams(RefugioVo::fromArray($this->request->body()));
            
            if (!RefugioModel::update($refugio)) throw new Exception("Error al actualizar");
            Response::json($refugio->toArray(), 200);
        } catch (\Throwable $th) {
            error_log("RefugioController->update() " . $th->getMessage());
            Response::serverError();
        }
    }
}