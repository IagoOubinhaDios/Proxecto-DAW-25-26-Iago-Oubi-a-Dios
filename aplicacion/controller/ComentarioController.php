<?php
namespace controller;

use core\Request;
use core\Response;
use model\ComentarioModel;
use model\AnimalModel;
use model\UsuarioModel;
use model\vo\ComentarioVo;
use Exception;

class ComentarioController extends Controller
{
    private Request $request;

    public function __construct()
    {
        parent::__construct();
        $this->request = new Request();
    }

    /*
    |--------------------------------------------------------------------------
    | GET /animales/{id_animal}/comentarios
    |--------------------------------------------------------------------------
    */

    public function index_animal(int $idAnimal)
    {
        try {

            $registros = ComentarioModel::getByAnimal($idAnimal);

            $animal = AnimalModel::getById($idAnimal);

            if ($registros !== null && $animal !== null) {

                $this->vista->showView(
                    'lista_comentarios',
                    [
                        'comentarios' => $registros,
                        'animal' => $animal
                    ]
                );

            } else {

                $this->vista->showView('error_lista');

            }

        } catch (\Throwable $th) {

            error_log(
                "ComentarioController->index_animal() " .
                $th->getMessage()
            );

            $this->vista->showView('error_lista');
        }
    }

    /*
    |--------------------------------------------------------------------------
    | GET + POST formulario comentario
    |--------------------------------------------------------------------------
    */

    public function addComentario(int $id_animal)
    {
        $errores = [];

        $id_usuario =
            (int) ($_SESSION['usuario']['id'] ?? 0);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $contenido =
                trim($_POST['contenido'] ?? '');

            $puntuacion =
                (int) ($_POST['puntuacion'] ?? 0);

            if ($contenido === '') {

                $errores[] =
                    'Contenido vacío';

            }

            if (
                $puntuacion < 1 ||
                $puntuacion > 5
            ) {

                $errores[] =
                    'Puntuación inválida';

            }

            if ($id_usuario <= 0) {

                $errores[] =
                    'Usuario inválido';

            }

            if ($id_animal <= 0) {

                $errores[] =
                    'Animal inválido';

            }

            if (!empty($errores)) {

                $animal =
                    AnimalModel::getById($id_animal);

                $this->vista->showView(
                    "formulario_add_comentario",
                    [
                        'errores' => $errores,
                        'animal' => $animal
                    ]
                );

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

                $this->vista->showView(
                    "error_add"
                );

            } else {

                header(
                    "Location: /animales/$id_animal/comentarios"
                );

                exit;
            }

        } else {

            $animal =
                AnimalModel::getById($id_animal);

            $this->vista->showView(
                "formulario_add_comentario",
                [
                    'animal' => $animal
                ]
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | POST /animales/{id_animal}/comentarios
    |--------------------------------------------------------------------------
    */

    public function store(int $idAnimal)
    {
        try {

            $data = $_POST;

            $comentario = new ComentarioVo(
                null,
                trim($data['contenido']),
                (int) $data['puntuacion'],
                date('Y-m-d H:i:s'),
                (int) $_SESSION['usuario']['id'],
                $idAnimal
            );

            $ok = ComentarioModel::add($comentario);

            if (!$ok) {

                $this->vista->showView(
                    "error_add"
                );

                return;
            }

            header(
                "Location: /animales/$idAnimal/comentarios"
            );

            exit;

        } catch (\Throwable $th) {

            error_log(
                "ComentarioController->store() " .
                $th->getMessage()
            );

            $this->vista->showView("error");
        }
    }

    public function show(int $idComentario)
    {
        try {

            $comentario = ComentarioModel::getById($idComentario);

            if (!$comentario) {

                $this->vista->showView("error_lista");
                return;
            }

            $animal = AnimalModel::getById($comentario->getIdAnimal());
            $usuario = UsuarioModel::getById($comentario->getIdUsuario());

            $this->vista->showView(
                "comentario",
                [
                    'comentario' => $comentario,
                    'animal' => $animal,
                    'usuario' => $usuario
                ]
            );

        } catch (\Throwable $th) {

            error_log(
                "ComentarioController->show() " .
                $th->getMessage()
            );

            $this->vista->showView("error_lista");
        }
    }

    public function update(int $idComentario)
    {
        try {

            $comentarioActual =
                ComentarioModel::getById($idComentario);

            if (!$comentarioActual) {

                $this->vista->showView("error_update");
                return;
            }

            $comentario = new ComentarioVo();

            $comentario
                ->setIdComentario($idComentario)
                ->setContenido(
                    trim($_POST['contenido'])
                )
                ->setPuntuacion(
                    (int) $_POST['puntuacion']
                )
                ->setFecha(
                    $comentarioActual->getFecha()
                )
                ->setIdUsuario(
                    $comentarioActual->getIdUsuario()
                )
                ->setIdAnimal(
                    $comentarioActual->getIdAnimal()
                );

            $ok = ComentarioModel::update($comentario);

            if ($ok) {

                header(
                    "Location: /comentarios/" .
                    $idComentario
                );

                exit;
            }

            $this->vista->showView("error_update");

        } catch (\Throwable $th) {

            error_log(
                "ComentarioController->update() " .
                $th->getMessage()
            );

            $this->vista->showView("error_update");
        }
    }

    public function destroy(int $idComentario)
    {
        try {

            $comentario =
                ComentarioModel::getById($idComentario);

            if (!$comentario) {

                Response::notFound();
                return;
            }

            $idAnimal =
                $comentario->getIdAnimal();

            if (!ComentarioModel::delete($idComentario)) {

                $this->vista->showView("error_delete");
                return;
            }

            header(
                "Location: /animales/" .
                $idAnimal .
                "/comentarios"
            );

            exit;

        } catch (\Throwable $th) {

            error_log(
                "ComentarioController->destroy() " .
                $th->getMessage()
            );

            $this->vista->showView("error_delete");
        }
    }
}