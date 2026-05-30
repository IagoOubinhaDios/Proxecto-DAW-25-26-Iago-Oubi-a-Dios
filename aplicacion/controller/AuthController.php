<?php
namespace controller;

use view\View;
use core\Request;
use core\Response;
use model\UsuarioModel;
use model\AnimalModel;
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

            $this->vista->showView(
                "lista_animales",
                [
                    'animales' => AnimalModel::getFilter(),
                    'success' => 'Ya has iniciado sesión'
                ]
            );

            return;
        }

        $this->vista->showView("login");
    }

    public function login()
    {
        $user = UsuarioModel::getByNombreUsuarioPassword(
            trim($_POST['nombre_usuario'] ?? ''),
            trim($_POST['contrasena'] ?? '')
        );

        if ($user === null) {

            $this->vista->showView(
                "login",
                [
                    'errores' => [
                        'Usuario o contraseña incorrectos'
                    ]
                ]
            );

            return;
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

        if ($user->getIdTipo() == 3) {

            $animales = AnimalModel::getFilter([
                'id_refugio' => $user->getIdRefugio()
            ]);

        } else {

            $animales = AnimalModel::getFilter();
        }

        $this->vista->showView(
            "lista_animales",
            [
                'animales' => $animales
            ]
        );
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

        $this->vista->showView(
            "login",
            [
                'success' => 'Sesión cerrada correctamente'
            ]
        );

        exit;
    }

    // public function validateToken()
    // {
    //     $token = $this->request->getHeader('Authorization');

    //     if (!isset($token)) {
    //         Response::json(["messaje" => "Usuario no autenticado."], 401);
    //         return;
    //     }

    //     $token = str_replace('Bearer ', '', $token);

    //     try {
    //         $payload = JWT::decode($token, new Key($this->secretKey, 'HS256'));
    //         Response::json(["messaje" => "Usuario con id $payload->sub e email $payload->email. Autenticado!!"], 200);
    //     } catch (Exception $th) {
    //         Response::json(["messaje" => "Usuario no autenticado."], 401);
    //     }
    // }

    private function createJwt(UsuarioVo $vo, $expireSeconds)
    {
        $payload = [
            "sub" => $vo->getIdUsuario(),
            "nombre" => $vo->getNombreUsuario(),
            "email" => $vo->getEmail(),
            "tipo" => $vo->getIdTipo(),
            "iat" => time(),
            "exp" => time() + $expireSeconds
        ];

        return JWT::encode(
            $payload,
            $_ENV['JWT_SECRET_KEY'],
            $_ENV['JWT_ALGO']
        );
    }
}