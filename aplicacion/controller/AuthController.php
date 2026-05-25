<?php
namespace controller;

use view\View;
use core\Request;
use core\Response;
use model\UsuarioModel;
use model\RefugioModel;
use model\vo\UsuarioVo;
use Exception;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class AuthController extends Controller
{
    private Request $request;
    // private string $secretKey;
    private $secretKey = "sad98723hjnd0912.si237dh1209dhEHDFRJWI2d2..3";

    public function __construct()
    {
        parent::__construct();
        $this->request = new Request();
        // $this->secretKey = $_ENV['JWT_SECRET_KEY'];
    }

    // public function login(){
    //     $this->request->validate([
    //         'email'=>'string|required|max:256',
    //         'contrasena'=>'string|required|max:256',
    //         ]);
    //     $data = $this->request->body();
    //     $user = UsuarioModel::getByEmailPassword($data['email'], $data['contrasena']);
    //     if($user ===null){
    //         Response::json(['message'=>'No autenticado. Revise credenciales.'],401);
    //         return;
    //     }
    //     $token = self::createJwt($user, 3600);
    //     Response::json(['token'=> $token], 200);

    // }

    public function showLogin()
    {
        if (isset($_SESSION['usuario'])) {
            if ($_SESSION['usuario']['tipo'] == "Refugio") {
                // $idRefugio = RefugioModel::getFilter(['nombre' => $_SESSION['usuario']['nombre']])[0]->getIdRefugio();
                header("Location: index.php?controller=AnimalController&action=index&id_refugio=1");
            } else {
                header("Location: index.php?controller=AnimalController&action=index");
            }
            exit;
        }
        $this->vista->showView("login");
    }

    public function login()
    {
        // $this->request->validate([
        //     'email' => 'string|required|max:256',
        //     'contrasena' => 'string|required|max:256',
        // ]);

        // $data = $this->request->body();

        $user = UsuarioModel::getByNombreUsuarioPassword(
            $_POST['nombre_usuario'],
            $_POST['contrasena']
        );

        if ($user === null) {
            $this->vista->showView("login", ["error" => "No autenticado. Revise credenciales."]);
            exit;
        }

        $token = self::createJwt($user, 3600);

        $_SESSION['usuario'] = [
            'id' => $user->getIdUsuario(),
            'nombre_usuario' => $user->getNombreUsuario(),
            'email' => $user->getEmail(),
            'tipo' => $user->getIdTipo(),
            'id_refugio' => $user->getIdRefugio(),
            'premium' => $user->getPremium(),
            'fotografia' => $user->getFotografia(),
            'token' => $token
        ];

        setcookie(
            "token",
            $token,
            time() + 3600,
            "/",
            "",
            false,
            true
        );

        header("Location: /index.php?controller=AnimalController&action=index" . ($user->getIdTipo() == 3 ? "&id_refugio=" . $user->getIdRefugio() : ""));
        exit;
    }

    public function logout()
    {
        $_SESSION = [];

        if (ini_get("session.use_cookies")) {

            $params = session_get_cookie_params();

            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params["path"],
                $params["domain"],
                $params["secure"],
                $params["httponly"]
            );
        }

        session_destroy();

        setcookie(
            "token",
            "",
            time() - 3600,
            "/"
        );

        $this->vista->showView("login");

        exit;
    }

    public function register()
    {
        $this->request->validate([
            'nombre' => 'string|required|max:128',
            'email' => 'string|required|max:256',
            'contrasena' => 'string|required|max:256',
        ]);
        $data = $this->request->body();
        $usuario = UsuarioVo::fromArray($data);
        $usuario = UsuarioModel::add($usuario);

        if ($usuario === null) {
            Response::serverError();
            return;
        }

        Response::json($usuario->toArray(), 201);
    }

    public function validateToken()
    {
        $token = $this->request->getHeader('Authorization');

        if (!isset($token)) {
            Response::json(["messaje" => "Usuario no autenticado."], 401);
            return;
        }

        $token = str_replace('Bearer ', '', $token);

        try {
            $payload = JWT::decode($token, new Key($this->secretKey, 'HS256'));
            Response::json(["messaje" => "Usuario con id $payload->sub e email $payload->email. Autenticado!!"], 200);
        } catch (Exception $th) {
            Response::json(["messaje" => "Usuario no autenticado."], 401);
        }


    }

    private function createJwt(UsuarioVo $vo, $expireSeconds)
    {

        $payload = [
            "sub" => $vo->getIdUsuario(),
            "email" => $vo->getEmail(),
            "tipo" => $vo->getIdTipo(),
            "iat" => time(),
            "exp" => time() + $expireSeconds
        ];

        $jwt = JWT::encode($payload, $this->secretKey, 'HS256');

        return $jwt;
    }
}