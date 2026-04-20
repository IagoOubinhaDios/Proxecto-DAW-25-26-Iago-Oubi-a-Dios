<?php
namespace controller;

use core\Request;
use core\Response;
use model\ComentarioModel;
use model\vo\ComentarioVo;
use Exception;

class ComentarioController
{
    private Request $request;

    public function __construct() {
        $this->request = new Request();
    }

    public function index_animal(int $idAnimal) {
        try {
            $comentarios = ComentarioModel::getByAnimal($idAnimal);
            Response::json(array_map(fn($c) => $c->toArray(), $comentarios), 200);
        } catch (\Throwable $th) {
            error_log("ComentarioController->index_animal() " . $th->getMessage());
            Response::serverError();
        }
    }

    public function store(int $idAnimal) {
        try {
            $this->request->validate([
                'contenido' => 'required|string',
                'puntuacion' => 'required|numeric',
                'id_usuario' => 'required|numeric'
            ]);
            $data = $this->request->body();
            $data['id_animal'] = $idAnimal;
            $comentario = ComentarioModel::add(ComentarioVo::fromArray($data));
            if (!$comentario) throw new Exception("Error al crear comentario");
            Response::json($comentario->toArray(), 201);
        } catch (\Throwable $th) {
            error_log("ComentarioController->store() " . $th->getMessage());
            Response::serverError();
        }
    }
}