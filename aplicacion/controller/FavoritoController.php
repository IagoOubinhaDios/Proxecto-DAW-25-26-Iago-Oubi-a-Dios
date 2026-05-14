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

    public function listarFavoritos() {
        try {
            $idUsuario = $_GET['id_usuario'] ?? null;
            if (isset($idUsuario)) {
                $registros = FavoritoModel::getByUsuarioId($idUsuario);
                if (isset($registros)) {
                    $this->vista->showView('lista_favoritos', $registros);
                } else {
                    $this->vista->showView('error_lista');
                }
            } else {
                $this->vista->showView('error_lista');
            }
        } catch (\Throwable $th) {
            error_log("FavoritoController->listarFavoritos() " . $th->getMessage());
            // Response::serverError();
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

    public function addFavorito()
    {
        $errores = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $id_usuario = trim($_POST['id_usuario'] ?? '');
            $id_animal = trim($_POST['id_animal'] ?? '');
            $fecha = trim($_POST['fecha'] ?? '');

            if ($id_usuario === '' || !is_numeric($id_usuario)) {
                $errores[] = 'ID usuario inválido';
            }

            if ($id_animal === '' || !is_numeric($id_animal)) {
                $errores[] = 'ID animal inválido';
            }

            if ($fecha === '') {
                $errores[] = 'Fecha vacía';
            }

            if ($fecha !== '') {
                $fecha .= ' 00:00:00';
            }

            if (!empty($errores)) {

                $this->vista->showView(
                    "formulario_add_favorito",
                    $errores
                );

                return;
            }

            $favorito = new FavoritoVo(
                null,
                (int)$id_usuario,
                (int)$id_animal,
                $fecha
            );

            if (!FavoritoModel::add($favorito)) {

                $this->vista->showView("error_add");

            } else {

                $this->vista->showView(
                    "add_ok",
                    ["Favorito"]
                );
            }

        } else {

            $this->vista->showView(
                "formulario_add_favorito"
            );
        }
    }

    public function deleteFavorito()
    {
        $id_usuario = $_GET['id_usuario'] ?? null;
        $id_animal = $_GET['id_animal'] ?? null;

        if (($id_usuario === null || !is_numeric($id_usuario)) || ($id_animal === null || !is_numeric($id_animal))) {
            $this->vista->showView(
                "error_delete",
                ["ID de favorito inválido"]
            );
            return;
        }

        if (!FavoritoModel::delete((int)$id_usuario, (int)$id_animal)) {
            $this->vista->showView(
                "error_delete",
                ["No se pudo eliminar el animal de favoritos"]
            );
        } else {
            $this->vista->showView(
                "delete_ok",
                ["Favorito"]
            );
        }
    }
}