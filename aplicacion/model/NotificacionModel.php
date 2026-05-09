<?php

namespace model;

use model\vo\NotificacionVo;
use PDO;
use PDOException;

class NotificacionModel extends Model
{
    public static function getByUsuario(int $idUsuario): array
    {
        $sql = 'SELECT * FROM NOTIFICACIONES WHERE id_usuario = :id ORDER BY fecha DESC';
        $db = null;
        $results = [];

        try {
            $db = self::getConnection();
            $stmt = $db->prepare($sql);
            $stmt->bindValue(':id', $idUsuario, PDO::PARAM_INT);
            $stmt->execute();

            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $results[] = NotificacionVo::fromArray($row);
            }
        } catch (PDOException $e) {
            error_log($e->getMessage());
        } finally {
            $db = null;
        }
        return $results;
    }

    public static function getById(int $id): ?NotificacionVo
    {
        $sql = 'SELECT * FROM NOTIFICACIONES WHERE id_notificacion = :id';
        $db = null;
        $result = null;
        try {
            $db = self::getConnection();
            $stmt = $db->prepare($sql);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            $data = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($data) $result = NotificacionVo::fromArray($data);
        } catch (PDOException $e) {
            error_log($e->getMessage());
        } finally { $db = null; }
        return $result;
    }

    public static function add(NotificacionVo $notificacion): ?NotificacionVo
    {
        $sql = 'INSERT INTO NOTIFICACIONES
                (tipo, mensaje, leida, fecha, id_usuario)
                VALUES
                (:tipo, :mensaje, :leida, :fecha, :id_usuario)';

        $db = null;
        $result = null;

        try {

            $db = self::getConnection();

            $stmt = $db->prepare($sql);

            $stmt->bindValue(':tipo', $notificacion->getTipo(), PDO::PARAM_STR);
            $stmt->bindValue(':mensaje', $notificacion->getMensaje(), PDO::PARAM_STR);
            $stmt->bindValue(':leida', $notificacion->isLeida(), PDO::PARAM_BOOL);
            $stmt->bindValue(':fecha', $notificacion->getFecha(), PDO::PARAM_STR);
            $stmt->bindValue(':id_usuario', $notificacion->getIdUsuario(), PDO::PARAM_INT);

            $stmt->execute();

            $notificacion->setIdNotificacion((int)$db->lastInsertId());

            $result = $notificacion;

        } catch (PDOException $e) {

            error_log($e->getMessage());

            $result = null;

        } finally {

            $db = null;
        }

        return $result;
    }

    public static function update(NotificacionVo $notif): bool
    {
        $sql = 'UPDATE NOTIFICACIONES SET leida = :leida WHERE id_notificacion = :id';
        $db = null;

        try {
            $db = self::getConnection();
            $stmt = $db->prepare($sql);
            $stmt->bindValue(':leida', $notif->isLeida(), PDO::PARAM_BOOL);
            $stmt->bindValue(':id', $notif->getIdNotificacion(), PDO::PARAM_INT);
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log($e->getMessage());
            return false;
        } finally {
            $db = null;
        }
    }

    public static function delete(int $id): bool
    {
        $sql = 'DELETE FROM NOTIFICACIONES
            WHERE id_notificacion = :id_notificacion';

        $db = null;
        $result = false;

        try {
            $db = self::getConnection();
            $stmt = $db->prepare($sql);
            $stmt->bindValue(':id_notificacion', $id, PDO::PARAM_INT);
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