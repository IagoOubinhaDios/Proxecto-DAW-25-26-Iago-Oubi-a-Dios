<?php
namespace controller;

use core\Request;
use core\Response;
use model\ComentarioModel;
use model\AnimalModel;
use model\vo\ComentarioVo;
use Exception;

class ComentarioController extends Controller
{
    private Request $request;

    public function __construct() {
        parent::__construct();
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

    public function index() {
        try {
            $idAnimal = $_GET['id_animal'] ?? null;
            if (isset($idAnimal)) {
                $registros = ComentarioModel::getByAnimal($idAnimal);
                $animal = AnimalModel::getById((int)$idAnimal);
                if (isset($registros)) {
                    $this->vista->showView('lista_comentarios', ['comentarios' => $registros, 'animal' => $animal]);
                } else {
                    $this->vista->showView('error_lista');
                }
            } else {
                $this->vista->showView('error_lista');
            }
        } catch (\Throwable $th) {
            error_log("ComentarioController->index() " . $th->getMessage());
            // Response::serverError();
        }
    }

    public function addComentario() {
    $errores = [];

    $id_usuario = (int)($_GET['id_usuario'] ?? 0);
    $id_animal = (int)($_GET['id_animal'] ?? 0);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $contenido = trim($_POST['contenido'] ?? '');
        $puntuacion = (int)($_POST['puntuacion'] ?? 0);

        if ($contenido === '') $errores[] = 'Contenido vacío';

        if ($puntuacion < 1 || $puntuacion > 10) {
            $errores[] = 'Puntuación inválida (1-10)';
        }

        if ($id_usuario <= 0) $errores[] = 'Usuario inválido';
        if ($id_animal <= 0) $errores[] = 'Animal inválido';

        if (!empty($errores)) {
            $this->vista->showView("formulario_add_comentario", $errores);
            return;
        }

        $comentario = new ComentarioVo(
            null,
            $contenido,
            $puntuacion,
            date('Y-m-d H:i:s'),
            $id_usuario,
            $id_animal
        );

        if (!ComentarioModel::add($comentario)) {
            $this->vista->showView("error_add");
        } else {
            $this->vista->showView("add_ok", ["Comentario"]);
        }

    } else {
        $animal = AnimalModel::getById((int)$id_animal);
        $this->vista->showView("formulario_add_comentario", ['animal' => $animal]);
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

    public function deleteComentario()
    {
        $id = $_GET['id'] ?? null;

        if ($id === null || !is_numeric($id)) {
            $this->vista->showView(
                "error_delete",
                ["ID de comentario inválido"]
            );
            return;
        }

        if (!ComentarioModel::delete((int)$id)) {
            $this->vista->showView(
                "error_delete",
                ["No se pudo eliminar el comentario"]
            );
        } else {
            $this->vista->showView(
                "delete_ok",
                ["Comentario"]
            );
        }
    }
}