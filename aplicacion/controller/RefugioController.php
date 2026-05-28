<?php
namespace controller;

use core\Request;
use core\Response;
use model\RefugioModel;
use model\vo\RefugioVo;
use Exception;

class RefugioController extends Controller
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
                'id_refugio' => $_GET['id'] ?? null,
                'nombre' => $_GET['nombre'] ?? null,
                'ciudad' => $_GET['ciudad'] ?? null,
                'provincia' => $_GET['provincia'] ?? null,
                'comunidad' => $_GET['comunidad'] ?? null
            ];

            $refugios = RefugioModel::getFilter($filters);
            if ($refugios !== null) {
                $this->vista->showView("lista_refugios", $refugios);
            } else {
                $this->vista->showView("error_lista", []);
            }
        } catch (\Throwable $th) {
            error_log("RefugioController->index() " . $th->getMessage());
        }
    }

    public function show()
    {

        try {

            $id = $_GET['id'] ?? null;

            if (!$id) {
                $this->vista->showView("error");
                return;
            }

            $data = RefugioModel::getById((int) $id);

            if ($data !== null) {
                $this->vista->showView("refugio", [$data]);
            } else {
                $this->vista->showView("error");
            }

        } catch (\Throwable $th) {
            error_log("RefugioController->show() " . $th->getMessage());
        }
    }

    public function update()
    {
        try {

            /*
            |--------------------------------------------------------------------------
            | REFUGIO ACTUAL
            |--------------------------------------------------------------------------
            */

            $id_refugio = (int) ($_POST['id_refugio'] ?? 0);

            $refugioActual = RefugioModel::get(
                $id_refugio
            );

            if (!$refugioActual) {

                $this->vista->showView("error");

                return;
            }

            /*
            |--------------------------------------------------------------------------
            | FOTO
            |--------------------------------------------------------------------------
            */

            // Mantener actual por defecto
            $fotografia = $refugioActual->getFotografia();

            if (
                isset($_FILES['fotografia']) &&
                $_FILES['fotografia']['error'] === UPLOAD_ERR_OK
            ) {

                $nombreTmp =
                    $_FILES['fotografia']['tmp_name'];

                $nombreArchivo =
                    time() . "_" .
                    basename($_FILES['fotografia']['name']);

                $rutaDestino =
                    __DIR__ .
                    "/../uploads/refugios/" .
                    $nombreArchivo;

                if (
                    move_uploaded_file(
                        $nombreTmp,
                        $rutaDestino
                    )
                ) {

                    // guardar SOLO refugios/foto.jpg
                    $fotografia =
                        "refugios/" . $nombreArchivo;
                }
            }

            /*
            |--------------------------------------------------------------------------
            | DATOS
            |--------------------------------------------------------------------------
            */

            $nombre = trim($_POST['nombre'] ?? '');

            $descripcion = trim(
                $_POST['descripcion'] ?? ''
            );

            $email = trim($_POST['email'] ?? '');

            $telefono = trim(
                $_POST['telefono'] ?? ''
            );

            $direccion = trim(
                $_POST['direccion'] ?? ''
            );

            $ciudad = trim($_POST['ciudad'] ?? '');

            $provincia = trim(
                $_POST['provincia'] ?? ''
            );

            $comunidad = trim(
                $_POST['comunidad'] ?? ''
            );

            /*
            |--------------------------------------------------------------------------
            | VO
            |--------------------------------------------------------------------------
            */

            $refugio = new RefugioVo();

            $refugio->setIdRefugio($id_refugio)
                ->setNombre($nombre)
                ->setDescripcion($descripcion)
                ->setEmail($email)
                ->setTelefono($telefono)
                ->setDireccion($direccion)
                ->setCiudad($ciudad)
                ->setProvincia($provincia)
                ->setComunidad($comunidad)
                ->setFotografia($fotografia);

            /*
            |--------------------------------------------------------------------------
            | UPDATE
            |--------------------------------------------------------------------------
            */

            $ok = RefugioModel::update($refugio);

            if ($ok) {

                header(
                    "Location: index.php?controller=RefugioController&action=show&id="
                    . $id_refugio
                );

                exit;
            }

            $this->vista->showView("error");

        } catch (\Throwable $th) {

            error_log(
                "RefugioController->update(): "
                . $th->getMessage()
            );

            $this->vista->showView("error");
        }
    }

    public function addRefugio()
    {
        $errores = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            /*
            |--------------------------------------------------------------------------
            | DATOS
            |--------------------------------------------------------------------------
            */

            $nombre =
                trim($_POST['nombre'] ?? '');

            $descripcion =
                trim($_POST['descripcion'] ?? '');

            $email =
                trim($_POST['email'] ?? '');

            $telefono =
                trim($_POST['telefono'] ?? '');

            $direccion =
                trim($_POST['direccion'] ?? '');

            $ciudad =
                trim($_POST['ciudad'] ?? '');

            $provincia =
                trim($_POST['provincia'] ?? '');

            $comunidad =
                trim($_POST['comunidad'] ?? '');

            /*
            |--------------------------------------------------------------------------
            | VALIDACIONES
            |--------------------------------------------------------------------------
            */

            if ($nombre === '') {
                $errores[] = 'Nombre vacío';
            }

            if (
                $email === '' ||
                !filter_var($email, FILTER_VALIDATE_EMAIL)
            ) {
                $errores[] = 'Email inválido';
            }

            if ($direccion === '') {
                $errores[] = 'Dirección vacía';
            }

            if ($ciudad === '') {
                $errores[] = 'Ciudad vacía';
            }

            if ($provincia === '') {
                $errores[] = 'Provincia vacía';
            }

            if ($comunidad === '') {
                $errores[] = 'Comunidad vacía';
            }

            /*
            |--------------------------------------------------------------------------
            | FOTO
            |--------------------------------------------------------------------------
            */

            $fotografia = null;

            if (
                isset($_FILES['fotografia']) &&
                $_FILES['fotografia']['error'] === UPLOAD_ERR_OK
            ) {

                $nombreTmp =
                    $_FILES['fotografia']['tmp_name'];

                $nombreArchivo =
                    time() . "_" .
                    basename($_FILES['fotografia']['name']);

                $rutaDestino =
                    __DIR__ .
                    "/../uploads/refugios/" .
                    $nombreArchivo;

                if (
                    move_uploaded_file(
                        $nombreTmp,
                        $rutaDestino
                    )
                ) {

                    $fotografia =
                        "refugios/" . $nombreArchivo;
                }
            }

            /*
            |--------------------------------------------------------------------------
            | ERRORES
            |--------------------------------------------------------------------------
            */

            if (!empty($errores)) {

                $this->vista->showView(
                    "formulario_add_refugio",
                    $errores
                );

                return;
            }

            /*
            |--------------------------------------------------------------------------
            | VO
            |--------------------------------------------------------------------------
            */

            $refugio = new RefugioVo(
                null,
                $nombre,
                $descripcion,
                $email,
                $telefono,
                $direccion,
                $ciudad,
                $provincia,
                $comunidad,
                date('Y-m-d H:i:s')
            );

            $refugio->setFotografia(
                $fotografia
            );

            /*
            |--------------------------------------------------------------------------
            | INSERT
            |--------------------------------------------------------------------------
            */

            if (!RefugioModel::add($refugio)) {

                $this->vista->showView(
                    "error_add"
                );

            } else {

                $this->vista->showView(
                    "add_ok",
                    ["Refugio"]
                );
            }

        } else {

            $this->vista->showView(
                "formulario_add_refugio"
            );
        }
    }

    public function deleteRefugio()
    {
        $id = $_GET['id'] ?? null;

        if ($id === null || !is_numeric($id)) {
            $this->vista->showView(
                "error_delete",
                ["ID de refugio inválido"]
            );
            return;
        }

        if (!RefugioModel::delete((int) $id)) {
            $this->vista->showView(
                "error_delete",
                ["No se pudo eliminar la refugio"]
            );
        } else {
            $this->vista->showView(
                "delete_ok",
                ["Refugio"]
            );
        }
    }
}