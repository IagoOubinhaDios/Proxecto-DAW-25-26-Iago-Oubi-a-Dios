<?php

namespace model;

use model\vo\MensajeVo;
use PDO;
use PDOException;

class MensajeModel extends Model
{
    public static function getByUsuarioRecibe(int $idUsuario): array
    {
        $sql = 'SELECT * 
                FROM MENSAJES
                WHERE id_usuario_recibe = :id
                ORDER BY fecha_envio DESC';

        $db = null;
        $results = [];

        try {
            $db = self::getConnection();

            $stmt = $db->prepare($sql);

            $stmt->bindValue(':id', $idUsuario, PDO::PARAM_INT);

            $stmt->execute();

            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $results[] = MensajeVo::fromArray($row);
            }

        } catch (PDOException $e) {

            error_log($e->getMessage());

        } finally {

            $db = null;
        }

        return $results;
    }

    public static function add(MensajeVo $msg): ?MensajeVo
    {
        $sql = 'INSERT INTO MENSAJES
                (
                    contenido,
                    fecha_envio,
                    id_usuario_manda,
                    id_usuario_recibe
                )
                VALUES
                (
                    :cont,
                    NOW(),
                    :manda,
                    :recibe
                )';

        $db = null;

        try {

            $db = self::getConnection();

            $stmt = $db->prepare($sql);

            $stmt->bindValue(
                ':cont',
                $msg->getContenido(),
                PDO::PARAM_STR
            );

            $stmt->bindValue(
                ':manda',
                $msg->getIdUsuarioManda(),
                PDO::PARAM_INT
            );

            $stmt->bindValue(
                ':recibe',
                $msg->getIdUsuarioRecibe(),
                PDO::PARAM_INT
            );

            $stmt->execute();

            $msg->setIdMensaje((int)$db->lastInsertId());

            return $msg;

        } catch (PDOException $e) {

            error_log($e->getMessage());

            return null;

        } finally {

            $db = null;
        }
    }

    public static function delete(int $id): bool
    {
        $sql = 'DELETE FROM MENSAJES
                WHERE id_mensaje = :id_mensaje';

        $db = null;

        $result = false;

        try {

            $db = self::getConnection();

            $stmt = $db->prepare($sql);

            $stmt->bindValue(
                ':id_mensaje',
                $id,
                PDO::PARAM_INT
            );

            $result = $stmt->execute();

        } catch (PDOException $e) {

            error_log($e->getMessage());

            $result = false;

        } finally {

            $db = null;
        }

        return $result;
    }
}