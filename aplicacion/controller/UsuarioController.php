<?php
namespace controller;

use core\Request;
use core\Response;
use model\UsuarioModel;
use model\vo\UsuarioVo;
use Exception;

class UsuarioController
{
    private Request $request;

    public function __construct() {
        $this->request = new Request();
    }

    public function index() {
        try {
            $usuarios = UsuarioModel::getFilter();
            $json = array_map(fn($u) => $u->toArray(), $usuarios);
            Response::json($json, 200);
        } catch (\Throwable $th) {
            error_log("UsuarioController->index() " . $th->getMessage());
            Response::serverError();
        }
    }

    public function show(int $id) {
        try {
            $usuario = UsuarioModel::getById($id);
            if (!$usuario) {
                Response::notFound();
                return;
            }
            Response::json($usuario->toArray(), 200);
        } catch (\Throwable $th) {
            error_log("UsuarioController->show() " . $th->getMessage());
            Response::serverError();
        }
    }

    public function store() {
        try {
            $this->request->validate([
                'nombre' => 'required|string|max:100',
                'email' => 'required|string|max:150',
                'contrasena' => 'required|string'
            ]);
            $data = $this->request->body();
            $vo = UsuarioVo::fromArray($data);
            $nuevoUsuario = UsuarioModel::add($vo);
            
            if (!$nuevoUsuario) throw new Exception("Error al crear usuario");
            Response::json($nuevoUsuario->toArray(), 201);
        } catch (\Throwable $th) {
            error_log("UsuarioController->store() " . $th->getMessage());
            Response::serverError();
        }
    }
}