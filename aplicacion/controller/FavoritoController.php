<?php
namespace controller;

use core\Request;
use core\Response;
use model\FavoritoModel;
use model\vo\FavoritoVo;

class FavoritoController extends Controller
{
    private Request $request;

    public function __construct() {
        parent::__construct();
        $this->request = new Request();
    }

    public function index_usuario(int $idUsuario) {
        try {
            $favoritos = FavoritoModel::getByUsuarioId($idUsuario);
            Response::json(array_map(fn($f) => $f->toArray(), $favoritos), 200);
        } catch (\Throwable $th) {
            error_log("FavoritoController->index_usuario() " . $th->getMessage());
            Response::serverError();
        }
    }

    public function store(int $idUsuario) {
        try {
            $this->request->validate(['id_animal' => 'required|numeric']);
            $data = $this->request->body();
            $data['id_usuario'] = $idUsuario;
            
            $vo = FavoritoVo::fromArray($data);
            $favorito = FavoritoModel::add($vo);
            
            if ($favorito) {
                Response::json($favorito->toArray(), 201);
            } else {
                Response::json(['error' => 'No se pudo añadir a favoritos'], 400);
            }
            
        } catch (\Throwable $th) {
            error_log("FavoritoController->store() " . $th->getMessage());
            Response::serverError();
        }
    }
}