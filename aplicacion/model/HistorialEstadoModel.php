<?php

namespace model;

use model\vo\HistorialEstadoVo;
use PDO;
use PDOException;

class HistorialEstadoModel extends Model
{
    public static function getByAnimal(int $idAnimal): array
    {
        $sql = 'SELECT * FROM HISTORIAL_ESTADOS WHERE id_animal = :id ORDER BY fecha_cambio DESC';
        $db = null;
        $results = [];

        try {
            $db = self::getConnection();
            $stmt = $db->prepare($sql);
            $stmt->bindValue(':id', $idAnimal, PDO::PARAM_INT);
            $stmt->execute();

            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $results[] = HistorialEstadoVo::fromArray($row);
            }
        } catch (PDOException $e) {
            error_log($e->getMessage());
        } finally {
            $db = null;
        }
        return $results;
    }

    public static function add(HistorialEstadoVo $historial): ?HistorialEstadoVo
    {
        $sql = 'INSERT INTO HISTORIAL_ESTADOS
                (estado, fecha_cambio, id_animal)
                VALUES
                (:estado, :fecha_cambio, :id_animal)';

        $db = null;
        $result = null;

        try {

            $db = self::getConnection();

            $stmt = $db->prepare($sql);

            $stmt->bindValue(':estado', $historial->getEstado(), PDO::PARAM_STR);
            $stmt->bindValue(':fecha_cambio', $historial->getFechaCambio(), PDO::PARAM_STR);
            $stmt->bindValue(':id_animal', $historial->getIdAnimal(), PDO::PARAM_INT);

            $stmt->execute();

            $historial->setIdHistorial((int)$db->lastInsertId());

            $result = $historial;

        } catch (PDOException $e) {

            error_log($e->getMessage());

            $result = null;

        } finally {

            $db = null;
        }

        return $result;
    }

    public static function delete(int $id): bool
    {
        $sql = 'DELETE FROM HISTORIAL_ESTADOS
            WHERE id_historial = :id_historial';

        $db = null;
        $result = false;

        try {
            $db = self::getConnection();
            $stmt = $db->prepare($sql);
            $stmt->bindValue(':id_historial', $id, PDO::PARAM_INT);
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