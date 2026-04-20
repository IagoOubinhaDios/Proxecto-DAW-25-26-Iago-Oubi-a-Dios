<?php
namespace controller;

use core\Request;
use core\Response;
use model\AnimalModel;
use model\vo\AnimalVo;
use Exception;

class AnimalController
{
    private Request $request;

    public function __construct() {
        $this->request = new Request();
    }

    public function index() {
        try {
            $animales = AnimalModel::getFilter();
            Response::json(array_map(fn($a) => $a->toArray(), $animales), 200);
        } catch (\Throwable $th) {
            error_log("AnimalController->index() " . $th->getMessage());
            Response::serverError();
        }
    }

    public function show_refugio(int $idRefugio) {
        try {
            // Siguiendo el ejemplo de discos de una banda
            $animales = AnimalModel::getByRefugioId($idRefugio);
            Response::json(array_map(fn($a) => $a->toArray(), $animales), 200);
        } catch (\Throwable $th) {
            error_log("AnimalController->show_refugio() " . $th->getMessage());
            Response::serverError();
        }
    }

    public function store(int $idRefugio) {
        try {
            $this->request->validate([
                'nombre' => 'required|string',
                'especie' => 'required|string',
                'estado' => 'required'
            ]);
            $data = $this->request->body();
            $data['id_refugio'] = $idRefugio; // Forzar el ID del refugio de la URL
            
            $animal = AnimalVo::fromArray($data);
            $animal = AnimalModel::add($animal);
            
            if (!$animal) throw new Exception("Error al insertar animal");
            Response::json($animal->toArray(), 201);
        } catch (\Throwable $th) {
            error_log("AnimalController->store() " . $th->getMessage());
            Response::serverError();
        }
    }

    public function destroy(int $id) {
        try {
            if (AnimalModel::delete($id)) {
                Response::json(['mensaje' => "Animal $id eliminado"], 200);
            } else {
                Response::notFound();
            }
        } catch (\Throwable $th) {
            error_log("AnimalController->destroy() " . $th->getMessage());
            Response::serverError();
        }
    }
}