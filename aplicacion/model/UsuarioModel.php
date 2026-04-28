<?php

namespace model;

use model\vo\UsuarioVo;
use PDO;
use PDOException;

class UsuarioModel extends Model
{
    /**
     * Obtiene un usuario a partir de su ID.
     *
     * @param int $id Identificador del usuario
     * @return UsuarioVo|null Usuario encontrado o null si no existe
     */
    public static function get(int $id): ?UsuarioVo
    {
        $sql = 'SELECT id, nombre, apellidos, email, contrasena, telefono, tipo_usuario
                FROM USUARIOS
                WHERE id_usuario = :id';
        $db = null;
        $result = null;

        try {
            $db = self::getConnection();
            $stmt = $db->prepare($sql);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();

            $data = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($data !== false) {
                $result = UsuarioVo::fromArray($data);
            }
        } catch (PDOException $e) {
            error_log($e->getMessage());
        } finally {
            $db = null;
        }

        return $result;
    }

    /**
     * Inserta un nuevo usuario en la base de datos.
     *
     * La contraseña se almacena hasheada usando password_hash().
     *
     * @param UsuarioVo $usuario Objeto UsuarioVo a insertar
     * @return UsuarioVo|null Usuario insertado con ID asignado o null si falla
     */
    public static function add(UsuarioVo $usuario): ?UsuarioVo
    {
        $sql = 'INSERT INTO USUARIOS
                (nombre, apellidos, email, contrasena, telefono, localizacion, tipo_usuario, estado, fecha_registro)
                VALUES
                (:nombre, :apellidos, :email, :contrasena, :telefono, :localizacion, :tipo_usuario, :estado, NOW())';
        $db = null;
        $result = null;

        try {
            $db = self::getConnection();
            $stmt = $db->prepare($sql);

            $stmt->bindValue(':nombre', $usuario->getNombre(), PDO::PARAM_STR);
            $stmt->bindValue(':apellidos', $usuario->getApellidos(), PDO::PARAM_STR);
            $stmt->bindValue(':email', $usuario->getEmail(), PDO::PARAM_STR);
            $stmt->bindValue(
                ':contrasena',
                password_hash($usuario->getContrasena(), PASSWORD_DEFAULT),
                PDO::PARAM_STR
            );
            $stmt->bindValue(':telefono', $usuario->getTelefono(), PDO::PARAM_STR);
            $stmt->bindValue(':localizacion', $usuario->getLocalizacion(), PDO::PARAM_STR);
            $stmt->bindValue(':tipo_usuario', $usuario->getTipoUsuario(), PDO::PARAM_STR);
            $stmt->bindValue(':estado', $usuario->getEstado(), PDO::PARAM_STR);

            $stmt->execute();

            $usuario->setIdUsuario((int)$db->lastInsertId());
            $result = $usuario;
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $result = null;
        } finally {
            $db = null;
        }

        return $result;
    }

    /**
     * Obtiene un usuario por su ID.
     */
    public static function getById(int $id): ?UsuarioVo
    {
        // Reutiliza la lógica de la función get() si ya la tienes, 
        // o implementa esta versión:
        $sql = 'SELECT * FROM USUARIOS WHERE id_usuario = :id';
        $db = null;
        $result = null;
        try {
            $db = self::getConnection();
            $stmt = $db->prepare($sql);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            $data = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($data) $result = UsuarioVo::fromArray($data);
        } catch (PDOException $e) {
            error_log($e->getMessage());
        } finally { $db = null; }
        return $result;
    }

    /**
     * Obtiene todos los usuarios (o filtrados por estado).
     */
    public static function getFilter(): array
    {
        $sql = 'SELECT * FROM USUARIOS';
        $db = null;
        $results = [];
        try {
            $db = self::getConnection();
            $stmt = $db->query($sql);
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $results[] = UsuarioVo::fromArray($row);
            }
        } catch (PDOException $e) {
            error_log($e->getMessage());
        } finally { $db = null; }
        return $results;
    }

    /**
     * Elimina un usuario a partir de su ID.
     *
     * @param int $id Identificador del usuario
     * @return bool True si se elimina correctamente
     */
    public static function delete(int $id): bool
    {
        $sql = 'DELETE FROM USUARIOS WHERE id_usuario = :id';
        $db = null;
        $result = false;

        try {
            $db = self::getConnection();
            $stmt = $db->prepare($sql);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $result = $stmt->execute();
        } catch (PDOException $e) {
            error_log($e->getMessage());
        } finally {
            $db = null;
        }

        return $result;
    }

    /**
     * Actualiza los datos de un usuario existente.
     *
     * @param UsuarioVo $usuario Objeto UsuarioVo con los datos actualizados
     * @return bool True si la actualización se realiza correctamente
     */
    public static function update(UsuarioVo $usuario): bool
    {
        $sql = 'UPDATE USUARIOS
                SET nombre = :nombre,
                    apellidos = :apellidos,
                    email = :email,
                    telefono = :telefono,
                    localizacion = :localizacion,
                    tipo_usuario = :tipo_usuario,
                    estado = :estado
                WHERE id_usuario = :id';
        $db = null;
        $result = false;

        try {
            $db = self::getConnection();
            $stmt = $db->prepare($sql);

            $stmt->bindValue(':nombre', $usuario->getNombre(), PDO::PARAM_STR);
            $stmt->bindValue(':apellidos', $usuario->getApellidos(), PDO::PARAM_STR);
            $stmt->bindValue(':email', $usuario->getEmail(), PDO::PARAM_STR);
            $stmt->bindValue(':telefono ', $usuario->getTelefono(), PDO::PARAM_INT);
            $stmt->bindValue(':localizacion', $usuario->getLocalizacion(), PDO::PARAM_STR);
            $stmt->bindValue(':tipo_usuario', $usuario->getTipoUsuario(), PDO::PARAM_STR);
            $stmt->bindValue(':estado', $usuario->getEstado(), PDO::PARAM_STR);
            $stmt->bindValue(':id', $usuario->getIdUsuario(), PDO::PARAM_INT);

            $result = $stmt->execute();
        } catch (PDOException $e) {
            error_log($e->getMessage());
        } finally {
            $db = null;
        }

        return $result;
    }

    /**
     * Obtiene un usuario a partir de su email y contraseña.
     *
     * La contraseña se valida usando password_verify().
     *
     * @param string $email Email del usuario
     * @param string $password Contraseña en texto plano
     * @return UsuarioVo|null Usuario autenticado o null si no coincide
     */
    public static function getByEmailPassword(string $email, string $password): ?UsuarioVo
    {
        $sql = 'SELECT id, nombre, apellidos, email, contrasena, telefono, localizacion, tipo_usuario, estado
                FROM USUARIOS
                WHERE email = :email';
        $db = null;
        $result = null;

        try {
            $db = self::getConnection();
            $stmt = $db->prepare($sql);
            $stmt->bindValue(':email', $email, PDO::PARAM_STR);
            $stmt->execute();

            $data = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($data !== false && password_verify($password, $data['password'])) {
                $result = UsuarioVo::fromArray($data);
            }
        } catch (PDOException $e) {
            error_log($e->getMessage());
        } finally {
            $db = null;
        }

        return $result;
    }
}