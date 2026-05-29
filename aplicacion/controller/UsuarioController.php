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
    
    public function index()
    {
        try {
            $filters = [
                'id_usuario' => $_GET['id_usuario'] ?? null, 
                'nombre' => $_GET['nombre'] ?? null, 
                'apellidos' => $_GET['apellidos'] ?? null, 
                'email' => $_GET['email'] ?? null, 
                'telefono' => $_GET['telefono'] ?? null, 
                'localizacion' => $_GET['localizacion'] ?? null, 
                'id_tipo' => $_GET['id_tipo'] ?? null, 
                'estado' => $_GET['estado'] ?? null, 
                'fecha_registro' => $_GET['fecha_registro'] ?? null];
            $usuarios = UsuarioModel::getFilter($filters);
            if ($usuarios !== null) {
                $this->vista->showView("lista_usuarios", $usuarios);
            } else {
                $this->vista->showView("error_lista");
            }
        } catch (\Throwable $th) {
            error_log("UsuarioController->index() " . $th->getMessage());
            $this->vista->showView("error_lista");
        }
    } 
    
    public function show(int $id_usuario)
    {
        try {
            $usuario = UsuarioModel::get($id_usuario);
            if (!$usuario) {
                $this->vista->showView("error_show");
                return;
            }
            $this->vista->showView("usuario", ["usuario" => $usuario]);
        } catch (\Throwable $th) {
            error_log("UsuarioController->show() " . $th->getMessage());
            $this->vista->showView("error_show");
        }
    }

    public function add()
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
            $estado = trim($_POST['estado'] ?? '');
            $premium = (int) ($_POST['premium'] ?? 0);
            $fotografia = null;
            $id_refugio = empty($_POST['id_refugio']) ? null : (int) $_POST['id_refugio'];
            if ($nombre_usuario === '') {
                $errores[] = "Nombre usuario vacío";
            }
            if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errores[] = "Email inválido";
            }
            if ($contrasena === '') {
                $errores[] = "Contraseña vacía";
            }
            if ($id_tipo <= 0) {
                $errores[] = "Tipo usuario inválido";
            }
            if ($estado === '') {
                $errores[] = "Estado vacío";
            } 
            if (isset($_FILES['fotografia']) && $_FILES['fotografia']['error'] === UPLOAD_ERR_OK) {
                $nombreTmp = $_FILES['fotografia']['tmp_name'];
                $nombreArchivo = time() . "_" . basename($_FILES['fotografia']['name']);
                $rutaDestino = __DIR__ . "/../uploads/usuarios/" . $nombreArchivo;
                if (move_uploaded_file($nombreTmp, $rutaDestino)) {
                    $fotografia = "usuarios/" . $nombreArchivo;
                }
            }
            if (!empty($errores)) {
                $refugios = RefugioModel::getRefugiosSinCuenta();
                $this->vista->showView("formulario_add_usuario", ["errores" => $errores, "refugios" => $refugios]);
                return;
            }
            $usuario = new UsuarioVo(null, $nombre_usuario, $nombre, $apellidos, $email, $contrasena, $telefono, $localizacion, $id_tipo, $estado, $fotografia, date('Y-m-d H:i:s'), $premium, $id_refugio);
            if (!UsuarioModel::add($usuario)) {
                $this->vista->showView("error_add");
            } else {
                header("Location: /login");
                exit();
            }
        } else {
            $refugios = RefugioModel::getRefugiosSinCuenta();
            $this->vista->showView("formulario_add_usuario", ["refugios" => $refugios]);
        }
    }

    public function store()
    {
        try {
            $this->request->validate(['nombre_usuario' => 'required|string|max:50', 'email' => 'required|string|max:150', 'contrasena' => 'required|string']);
            $data = $this->request->body();
            $usuario = UsuarioModel::add(UsuarioVo::fromArray($data));
            if (!$usuario) {
                throw new Exception("Error al crear usuario");
            }
            Response::json($usuario->toArray(), 201);
        } catch (\Throwable $th) {
            error_log("UsuarioController->store() " . $th->getMessage());
            Response::serverError();
        }
    } /* |-------------------------------------------------------------------------- | UPDATE |-------------------------------------------------------------------------- */
    public function update(int $id_usuario)
    {
        try {
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                header("Location: /");
                exit();
            } /* |-------------------------------------------------------------------------- | USUARIO ACTUAL |-------------------------------------------------------------------------- */
            $usuarioActual = UsuarioModel::get($id_usuario);
            if (!$usuarioActual) {
                $this->vista->showView("error_update");
                return;
            } /* |-------------------------------------------------------------------------- | FOTO |-------------------------------------------------------------------------- */
            $fotografia = $usuarioActual->getFotografia();
            if (isset($_FILES['fotografia']) && $_FILES['fotografia']['error'] === UPLOAD_ERR_OK) {
                $nombreTmp = $_FILES['fotografia']['tmp_name'];
                $nombreArchivo = time() . "_" . basename($_FILES['fotografia']['name']);
                $rutaDestino = __DIR__ . "/../uploads/usuarios/" . $nombreArchivo;
                if (move_uploaded_file($nombreTmp, $rutaDestino)) {
                    $fotografia = "usuarios/" . $nombreArchivo;
                }
            } /* |-------------------------------------------------------------------------- | NUEVO USUARIO |-------------------------------------------------------------------------- */
            $usuario = new UsuarioVo($id_usuario, trim($_POST['nombre_usuario'] ?? ''), trim($_POST['nombre'] ?? ''), trim($_POST['apellidos'] ?? ''), trim($_POST['email'] ?? ''), $usuarioActual->getContrasena(), trim($_POST['telefono'] ?? ''), trim($_POST['localizacion'] ?? ''), $usuarioActual->getIdTipo(), trim($_POST['estado'] ?? ''), $fotografia, $usuarioActual->getFechaRegistro(), $usuarioActual->getPremium(), $usuarioActual->getIdRefugio()); /* |-------------------------------------------------------------------------- | UPDATE |-------------------------------------------------------------------------- */
            if (!UsuarioModel::update($usuario)) {
                $this->vista->showView("error_update");
                return;
            } /* |-------------------------------------------------------------------------- | SESIÓN |-------------------------------------------------------------------------- */
            $_SESSION['usuario']['nombre_usuario'] = $usuario->getNombreUsuario();
            $_SESSION['usuario']['email'] = $usuario->getEmail();
            $_SESSION['usuario']['fotografia'] = $usuario->getFotografia(); /* |-------------------------------------------------------------------------- | REDIRECT |-------------------------------------------------------------------------- */
            header("Location: /usuarios/" . $id_usuario);
            exit();
        } catch (\Throwable $th) {
            error_log("UsuarioController->update() " . $th->getMessage());
            $this->vista->showView("error_update");
        }
    } /* |-------------------------------------------------------------------------- | DELETE |-------------------------------------------------------------------------- */
    public function destroy(int $id_usuario)
    {
        try {
            if (!UsuarioModel::delete($id_usuario)) {
                $this->vista->showView("error_delete");
            } else {
                $this->vista->showView("delete_ok", ["Usuario"]);
            }
        } catch (\Throwable $th) {
            error_log("UsuarioController->destroy() " . $th->getMessage());
            $this->vista->showView("error_delete");
        }
    }
}