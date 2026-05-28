<?php
namespace controller;

use core\Request;
use core\Response;
use model\UsuarioModel;
use model\RefugioModel;
use model\vo\UsuarioVo;
use Exception;

class UsuarioController extends Controller
{
    private Request $request;

    public function __construct()
    {
        parent::__construct();
        $this->request = new Request();
    }

    // public function index() {
    //     try {
    //         $usuarios = UsuarioModel::getFilter();
    //         $json = array_map(fn($u) => $u->toArray(), $usuarios);
    //         Response::json($json, 200);
    //     } catch (\Throwable $th) {
    //         error_log("UsuarioController->index() " . $th->getMessage());
    //         Response::serverError();
    //     }
    // }

    public function index()
    {
        try {
            $filters = [
                'id_usuario' => $_GET['id'] ?? null,
                'nombre' => $_GET['nombre'] ?? null,
                'apellidos' => $_GET['apellidos'] ?? null,
                'email' => $_GET['email'] ?? null,
                'telefono' => $_GET['telefono'] ?? null,
                'localizacion' => $_GET['localizacion'] ?? null,
                'tipo_usuario' => $_GET['tipo_usuario'] ?? null,
                'estado' => $_GET['estado'] ?? null,
                'fecha_registro' => $_GET['fecha_registro'] ?? null
            ];
            $usuarios = UsuarioModel::getFilter($filters);
            if ($usuarios !== null) {
                $this->vista->showView("lista_usuarios", $usuarios);
            } else {
                $this->vista->showView("error_lista");
            }
        } catch (\Throwable $th) {
            error_log("UsuarioController->index() " . $th->getMessage());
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

            $data = UsuarioModel::getById((int) $id);

            if ($data !== null) {

                $this->vista->showView("usuario", [
                    "usuario" => $data
                ]);

            } else {

                $this->vista->showView("error");

            }

        } catch (\Throwable $th) {

            error_log("UsuarioController->show() " . $th->getMessage());

        }
    }


    public function addUsuario()
    {
        $errores = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $nombre_usuario = trim($_POST['nombre_usuario'] ?? '');
            $nombre = trim($_POST['nombre'] ?? '');
            $apellidos = trim($_POST['apellidos'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $contrasena = trim($_POST['contrasena'] ?? '');
            $telefono = trim($_POST['telefono'] ?? '');
            $localizacion = trim($_POST['localizacion'] ?? '');
            $id_tipo = (int) ($_POST['id_tipo'] ?? 0);
            $fotografia = trim($_POST['fotografia'] ?? '');
            $estado = trim($_POST['estado'] ?? '');
            $premium = (int) ($_POST['premium'] ?? 0);

            $id_refugio = ($_POST['id_refugio'] === '')
                ? null
                : (int) $_POST['id_refugio'];

            // Validaciones
            if ($nombre_usuario === '') {
                $errores[] = 'Nombre de usuario vacío';
            }

            if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errores[] = 'Email inválido';
            }

            if ($contrasena === '') {
                $errores[] = 'Contraseña vacía';
            }

            if ($id_tipo === 0) {
                $errores[] = 'Tipo usuario vacío';
            }

            if ($estado === '') {
                $errores[] = 'Estado vacío';
            }

            if (!empty($errores)) {
                $this->vista->showView("formulario_add_usuario", $errores);
                return;
            }

            // $contrasenaHash = password_hash($contrasena, PASSWORD_DEFAULT);

            $usuario = new UsuarioVo(
                null,
                $nombre_usuario,
                $nombre,
                $apellidos,
                $email,
                $contrasena,
                $telefono,
                $localizacion,
                $id_tipo,
                $estado,
                $fotografia,
                date('Y-m-d H:i:s'),
                $premium,
                $id_refugio
            );

            if (!UsuarioModel::add($usuario)) {

                $this->vista->showView("error_add");

            } else {

                $this->vista->showView("add_ok", ["Usuario"]);
            }

        } else {
            $refugios = RefugioModel::getRefugiosSinCuenta();
            $this->vista->showView("formulario_add_usuario", ['refugios' => $refugios]);
        }
    }

    public function store()
    {
        try {
            $this->request->validate([
                'nombre' => 'required|string|max:100',
                'email' => 'required|string|max:150',
                'contrasena' => 'required|string'
            ]);
            $data = $this->request->body();
            $vo = UsuarioVo::fromArray($data);
            $nuevoUsuario = UsuarioModel::add($vo);

            if (!$nuevoUsuario)
                throw new Exception("Error al crear usuario");
            Response::json($nuevoUsuario->toArray(), 201);
        } catch (\Throwable $th) {
            error_log("UsuarioController->store() " . $th->getMessage());
            Response::serverError();
        }
    }

    public function update()
    {
        try {

            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

                header("Location: index.php");

                exit();
            }

            $id_usuario = (int) ($_POST['id_usuario'] ?? 0);

            if ($id_usuario <= 0) {

                $this->vista->showView(
                    "error_update",
                    ["Usuario inválido"]
                );

                return;
            }

            // Obtener usuario actual
            $usuarioActual = UsuarioModel::getById(
                $id_usuario
            );

            if (!$usuarioActual) {

                $this->vista->showView(
                    "error_update",
                    ["Usuario no encontrado"]
                );

                return;
            }

            /*
            |--------------------------------------------------------------------------
            | FOTO
            |--------------------------------------------------------------------------
            */

            // Mantener la actual por defecto
            $fotografia = $usuarioActual->getFotografia();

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
                    "/../uploads/usuarios/" .
                    $nombreArchivo;

                if (
                    move_uploaded_file(
                        $nombreTmp,
                        $rutaDestino
                    )
                ) {
                    $fotografia =
                        "usuarios/" . $nombreArchivo;
                }
            }

            /*
            |--------------------------------------------------------------------------
            | USUARIO ACTUALIZADO
            |--------------------------------------------------------------------------
            */

            $usuario = new UsuarioVo(

                $id_usuario,

                trim($_POST['nombre_usuario'] ?? ''),

                trim($_POST['nombre'] ?? ''),

                trim($_POST['apellidos'] ?? ''),

                trim($_POST['email'] ?? ''),
                $usuarioActual->getContrasena(),

                trim($_POST['telefono'] ?? ''),

                trim($_POST['localizacion'] ?? ''),
                $usuarioActual->getIdTipo(),

                trim($_POST['estado'] ?? ''),
                $fotografia,
                $usuarioActual->getFechaRegistro(),
                $usuarioActual->getPremium(),
                $usuarioActual->getIdRefugio()
            );

            /*
            |--------------------------------------------------------------------------
            | UPDATE
            |--------------------------------------------------------------------------
            */

            if (!UsuarioModel::update($usuario)) {

                $this->vista->showView(
                    "error_update",
                    ["No se pudo actualizar el usuario"]
                );

                return;
            }

            /*
            |--------------------------------------------------------------------------
            | ACTUALIZAR SESIÓN
            |--------------------------------------------------------------------------
            */

            $_SESSION['usuario']['nombre_usuario']
                = $usuario->getNombreUsuario();

            $_SESSION['usuario']['email']
                = $usuario->getEmail();

            $_SESSION['usuario']['fotografia']
                = $usuario->getFotografia();

            /*
            |--------------------------------------------------------------------------
            | REDIRECCIÓN
            |--------------------------------------------------------------------------
            */

            header(
                "Location: index.php?controller=UsuarioController&action=show&id="
                . $id_usuario
            );

            exit();

        } catch (\Throwable $th) {

            error_log(
                "UsuarioController->update(): "
                . $th->getMessage()
            );

            $this->vista->showView(
                "error_update",
                ["Error interno al actualizar usuario"]
            );
        }
    }

    public function deleteUsuario()
    {
        $id = $_GET['id'] ?? null;

        if ($id === null || !is_numeric($id)) {
            $this->vista->showView(
                "error_delete",
                ["ID de usuario inválido"]
            );
            return;
        }

        if (!UsuarioModel::delete((int) $id)) {
            $this->vista->showView(
                "error_delete",
                ["No se pudo eliminar la usuario"]
            );
        } else {
            $this->vista->showView(
                "delete_ok",
                ["Usuario"]
            );
        }
    }
}