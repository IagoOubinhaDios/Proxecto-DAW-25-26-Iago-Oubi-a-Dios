<?php

namespace controller;

use core\Request;
use core\Response;
use model\FavoritoModel;
use model\AnimalModel;
use model\vo\FavoritoVo;

class FavoritoController extends Controller
{
    private Request $request;

    public function __construct()
    {
        parent::__construct();
        $this->request = new Request();
    }

    // =========================
    // API
    // =========================

    public function index_usuario(int $idUsuario)
    {
        try {

            $favoritos = FavoritoModel::getByUsuarioId($idUsuario);

            $this->vista->showView(
                'lista_favoritos',
                [
                    'animales' => $favoritos
                ]
            );

        } catch (\Throwable $th) {

            error_log(
                "FavoritoController->index_usuario() " .
                $th->getMessage()
            );

            Response::serverError();
        }
    }

    public function store(int $idUsuario)
    {
        try {

            $this->request->validate([
                'id_animal' => 'required|numeric'
            ]);

            $data = $this->request->body();

            $data['id_usuario'] = $idUsuario;
            $data['fecha'] = date('Y-m-d H:i:s');

            $vo = FavoritoVo::fromArray($data);

            $favorito = FavoritoModel::add($vo);

            if ($favorito) {

                Response::json(
                    $favorito->toArray(),
                    201
                );

            } else {

                Response::json(
                    ['error' => 'No se pudo añadir a favoritos'],
                    400
                );
            }

        } catch (\Throwable $th) {

            error_log(
                "FavoritoController->store() " .
                $th->getMessage()
            );

            Response::serverError();
        }
    }

    public function destroy(int $idUsuario, int $idAnimal)
    {
        try {

            $ok = FavoritoModel::delete(
                $idUsuario,
                $idAnimal
            );

            if (!$ok) {

                Response::json(
                    ['error' => 'No se pudo eliminar'],
                    400
                );

                return;
            }

            Response::json(
                ['message' => 'Favorito eliminado'],
                200
            );

        } catch (\Throwable $th) {

            error_log(
                "FavoritoController->destroy() " .
                $th->getMessage()
            );

            Response::serverError();
        }
    }

    // =========================
    // VIEWS
    // =========================

    public function index()
    {
        try {

            if (!isset($_SESSION['usuario'])) {

                header("Location: /login");

                exit;
            }

            $idUsuario = $_SESSION['usuario']['id'];

            $registros = FavoritoModel::getByUsuarioId(
                $idUsuario
            );

            $this->vista->showView(
                'lista_favoritos',
                [
                    'animales' => $registros
                ]
            );

        } catch (\Throwable $th) {

            error_log(
                "FavoritoController->index() " .
                $th->getMessage()
            );

            $this->vista->showView('error_lista');
        }
    }

    public function addFavorito(int $idAnimal)
    {
        try {

            if (!isset($_SESSION['usuario'])) {

                header("Location: /login");

                exit;
            }

            $idUsuario = $_SESSION['usuario']['id'];

            if (
                FavoritoModel::existe(
                    $idUsuario,
                    $idAnimal
                )
            ) {

                header(
                    "Location: /animales/$idAnimal"
                );

                exit;
            }

            $favorito = new FavoritoVo(
                null,
                $idUsuario,
                $idAnimal,
                date('Y-m-d H:i:s')
            );

            FavoritoModel::add($favorito);

            header(
                "Location: /animales/$idAnimal"
            );

            exit;

        } catch (\Throwable $th) {

            error_log(
                "FavoritoController->addFavorito() " .
                $th->getMessage()
            );

            $this->vista->showView('error_add');
        }
    }

    public function deleteFavorito(int $idAnimal)
    {
        try {

            if (!isset($_SESSION['usuario'])) {

                header("Location: /login");

                exit;
            }

            $idUsuario = $_SESSION['usuario']['id'];

            FavoritoModel::delete(
                $idUsuario,
                $idAnimal
            );

            header("Location: /favoritos");

            exit;

        } catch (\Throwable $th) {

            error_log(
                "FavoritoController->deleteFavorito() " .
                $th->getMessage()
            );

            $this->vista->showView('error_delete');
        }
    }
}