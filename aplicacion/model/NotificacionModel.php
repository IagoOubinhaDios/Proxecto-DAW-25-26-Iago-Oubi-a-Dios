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
}