<?php

namespace controller;

use core\Request;
use core\Response;
use model\AdopcionModel;
use model\AnimalModel;
use model\EstadosAdopcionModel;
use model\RefugioModel;
use model\UsuarioModel;
use model\vo\AdopcionVo;

class AdopcionController extends Controller
{
    private Request $request;

    public function __construct()
    {
        parent::__construct();
        $this->request = new Request();
    }

    public function index()
    {
        try {

            $filters = [
                'id_usuario' => $_GET['id_usuario'] ?? null,
                'id_animal' => $_GET['id_animal'] ?? null,
                'id_refugio' => $_GET['id_refugio'] ?? null,
                'id_estado' => $_GET['id_estado'] ?? null
            ];

            $adopciones = AdopcionModel::getFilter($filters);

            if ($adopciones !== null) {
                $this->vista->showView("lista_adopciones", ['adopciones' => $adopciones]);
            } else {
                $this->vista->showView("error_lista");
            }

        } catch (\Throwable $th) {

            error_log("AdopcionController->index() " . $th->getMessage());
        }
    }

    public function listarAdopcionesAnimal()
    {
        $idAnimal = $_GET['id_animal'] ?? null;

        if (
            $idAnimal === null ||
            !is_numeric($idAnimal)
        ) {

            $this->vista->showView(
                "error_lista",
                ["ID animal inválido"]
            );

            return;
        }
        $adopciones = AdopcionModel::getByIdAnimal((int) $idAnimal);
        $this->vista->showView("lista_adopciones", ['adopciones' => $adopciones]);
    }

    public function show()
    {
        try {

            $id = $_GET['id'] ?? null;

            if (!$id) {
                $this->vista->showView("error_lista");
                return;
            }

            $adopcion = AdopcionModel::getById((int) $id);
            $animal = AnimalModel::getById($adopcion->getIdAnimal());
            $refugio = RefugioModel::getById($adopcion->getIdRefugio())['refugio'];
            $usuario = UsuarioModel::getById($adopcion->getIdUsuario());
            $estado = EstadosAdopcionModel::getById($adopcion->getIdEstado());

            if ($adopcion !== null) {
                $this->vista->showView("adopcion", [
                    'adopcion' => $adopcion,
                    'animal' => $animal,
                    'refugio' => $refugio,
                    'usuario' => $usuario,
                    'estado' => $estado
                ]);
            } else {
                $this->vista->showView("error_lista");
            }

        } catch (\Throwable $th) {

            error_log("AdopcionController->show() " . $th->getMessage());
        }
    }

    public function store()
    {
        try {

            $this->request->validate([
                'id_estado' => 'required|numeric',
                'nombre' => 'required',
                'apellidos' => 'required',
                'email' => 'required',
                'telefono' => 'required',
                'direccion' => 'required',
                'codigo_postal' => 'required',
                'fecha' => 'required',
                'id_usuario' => 'required|numeric',
                'id_animal' => 'required|numeric',
                'id_refugio' => 'required|numeric'
            ]);

            $adopcion = AdopcionModel::add(
                AdopcionVo::fromArray($this->request->body())
            );

            if ($adopcion === null) {
                Response::serverError();
                return;
            }

            Response::json($adopcion->toArray(), 201);

        } catch (\Throwable $th) {

            error_log("AdopcionController->store() " . $th->getMessage());

            Response::serverError();
        }
    }

    public function listarAdopcionesRefugio()
    {
        try {
            $idRefugio = $_GET['id_refugio'] ?? null;
            if ($idRefugio === null || !is_numeric($idRefugio)) {
                $this->vista->showView(
                    'error_lista',
                    ['ID refugio inválido']
                );
                return;
            }
            $registros = AdopcionModel::getByIdRefugio((int) $idRefugio);
            if ($registros !== null) {
                $this->vista->showView(
                    'lista_adopciones',
                    ['adopciones' => $registros]
                );
            } else {
                $this->vista->showView(
                    'error_lista',
                    ['Error obteniendo adopciones']
                );
            }
        } catch (\Throwable $th) {
            error_log(
                "AdopcionController->listarAdopcionesRefugio(): " .
                $th->getMessage()
            );
            $this->vista->showView('error_lista');
        }
    }

    public function addAdopcion()
    {
        $errores = [];

        $id_animal = (int) ($_GET['id_animal'] ?? 0);
        $animal = AnimalModel::getById($id_animal);

        if (!$animal) {
            $this->vista->showView("error", ["Animal no válido"]);
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $mensaje = trim($_POST['mensaje'] ?? '');
            $nombre = trim($_POST['nombre'] ?? '');
            $apellidos = trim($_POST['apellidos'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $telefono = trim($_POST['telefono'] ?? '');
            $direccion = trim($_POST['direccion'] ?? '');
            $codigo_postal = trim($_POST['codigo_postal'] ?? '');
            $fecha_cita = $_POST['fecha'] ?? null;

            $id_usuario = (int) ($_GET['id_usuario'] ?? 0);
            $id_refugio = $animal->getIdRefugio();

            if ($nombre === '')
                $errores[] = 'Nombre vacío';
            if ($apellidos === '')
                $errores[] = 'Apellidos vacíos';
            if (!filter_var($email, FILTER_VALIDATE_EMAIL))
                $errores[] = 'Email inválido';
            if ($telefono === '')
                $errores[] = 'Teléfono vacío';
            if ($direccion === '')
                $errores[] = 'Dirección vacía';
            if ($codigo_postal === '')
                $errores[] = 'Código postal vacío';
            if ($fecha_cita === null)
                $errores[] = 'Fecha inválida';

            if (!empty($errores)) {
                $this->vista->showView("formulario_add_adopcion", [
                    'errores' => $errores
                ]);
                return;
            }

            $adopcion = new AdopcionVo(
                null,
                1,
                $mensaje,
                $nombre,
                $apellidos,
                $email,
                $telefono,
                $direccion,
                $codigo_postal,
                $fecha_cita,
                $id_usuario,
                $id_animal,
                $id_refugio
            );

            AdopcionModel::add($adopcion);

            $this->vista->showView("add_ok", ["Adopción"]);
            return;
        }

        $this->vista->showView("formulario_add_adopcion", ['animal' => $animal]);
    }

    public function update()
    {
        try {

            $id_adopcion = (int) ($_GET['id'] ?? 0);
            $id_estado = (int) ($_GET['id_estado'] ?? 0);

            if ($id_adopcion <= 0 || $id_estado <= 0) {

                $this->vista->showView(
                    "error_update",
                    ["Datos inválidos"]
                );

                return;
            }

            $adopcion = AdopcionModel::getById($id_adopcion);

            if ($adopcion === null) {

                $this->vista->showView(
                    "error_update",
                    ["La adopción no existe"]
                );

                return;
            }

            /*
                Estados:
                1 -> Pendiente
                2 -> Denegada
                3 -> Aceptada
                4 -> Cancelada
            */

            $estado_actual = $adopcion->getIdEstado();

            // Validaciones de transición
            $permitido = false;

            if ($estado_actual == 1 && ($id_estado == 2 || $id_estado == 3)) {
                $permitido = true;
            }

            if ($estado_actual == 3 && $id_estado == 4) {
                $permitido = true;
            }

            if (!$permitido) {

                $this->vista->showView(
                    "error_update",
                    ["Cambio de estado no permitido"]
                );

                return;
            }

            $ok = AdopcionModel::updateEstado(
                $id_adopcion,
                $id_estado
            );

            if (!$ok) {

                $this->vista->showView(
                    "error_update",
                    ["No se pudo actualizar la adopción"]
                );

                return;
            }

            /*
                SOLO marcar el animal como adoptado
                si la adopción fue aceptada
            */
            if ($id_estado == 3) {

                AnimalModel::updateEstado(
                    $adopcion->getIdAnimal(),
                    3
                );
            }

            // Redirección al detalle actualizado
            header("Location: index.php?controller=AdopcionController&action=listarAdopcionesRefugio&id_refugio=" . $adopcion->getIdRefugio());

            exit;

        } catch (\Throwable $th) {
            error_log(
                "AdopcionController->update() " .
                $th->getMessage()
            );

            $this->vista->showView("error_lista");
        }
    }

    public function deleteAdopcion()
    {
        $id = $_GET['id'] ?? null;

        if ($id === null || !is_numeric($id)) {

            $this->vista->showView(
                "error_delete",
                ["ID de adopción inválido"]
            );

            return;
        }

        if (!AdopcionModel::delete((int) $id)) {

            $this->vista->showView(
                "error_delete",
                ["No se pudo eliminar la adopción"]
            );

        } else {

            $this->vista->showView(
                "delete_ok",
                ["Adopción"]
            );
        }
    }
}