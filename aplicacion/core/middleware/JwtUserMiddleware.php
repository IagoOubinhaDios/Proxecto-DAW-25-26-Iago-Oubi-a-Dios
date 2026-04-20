<?php
namespace core\middleware;
use core\Request;
use core\Response;
use model\UsuarioModel;
use Exception;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
class JwtUserMiddleware implements Middleware{
    public function handle(Request $request) {
        $token = $request->getHeader('Authorization');
        $token = str_replace('Bearer ','',$token);

        if(!isset($token)){
            Response::json(["messaje"=>"Usuario no autenticado."],401);
            return;
        }

        try {
            $payload = JWT::decode($token, new Key($_ENV['JWT_SECRET_KEY'],$_ENV['JWT_ALGO']));
            if($payload->rol != 'user') {
                Response::json(["messaje"=>"Token incorrecto para usuario."],401);
                exit;
            }

            $request->usuario = UsuarioModel::get($payload->sub);
        } catch (Exception $th) {
            Response::json(["messaje"=>"Usuario no autenticado."],401);
        }
    }
}