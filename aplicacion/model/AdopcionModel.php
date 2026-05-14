<?php

namespace model;

use model\vo\AdopcionVo;
use PDO;
use PDOException;

class AdopcionModel extends Model
{
    public static function getFilter(array $filters = []): ?array
    {
        $sql = "SELECT * FROM ADOPCIONES WHERE 1=1";

        $params = [];

        // Filtro por usuario
        if (!empty($filters['id_usuario'])) {
            $sql .= " AND id_usuario = :id_usuario";
            $params[':id_usuario'] = $filters['id_usuario'];
        }

        // Filtro por animal
        if (!empty($filters['id_animal'])) {
            $sql .= " AND id_animal = :id_animal";
            $params[':id_animal'] = $filters['id_animal'];
        }

        // Filtro por refugio
        if (!empty($filters['id_refugio'])) {
            $sql .= " AND id_refugio = :id_refugio";
            $params[':id_refugio'] = $filters['id_refugio'];
        }

        // Filtro por solicitud
        if (!empty($filters['id_solicitud'])) {
            $sql .= " AND id_solicitud = :id_solicitud";
            $params[':id_solicitud'] = $filters['id_solicitud'];
        }

        // Filtro por fecha exacta o aproximada
        if (!empty($filters['fecha'])) {
            $sql .= " AND DATE(fecha_adopcion) = :fecha";
            $params[':fecha'] = $filters['fecha'];
        }

        $db = null;
        $results = [];

        try {

            $db = self::getConnection();

            $stmt = $db->prepare($sql);

            foreach ($params as $key => $value) {
                $stmt->bindValue($key, $value);
            }

            $stmt->execute();

            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $results[] = AdopcionVo::fromArray($row);
            }

            return $results;

        } catch (PDOException $e) {

            error_log("AdopcionModel::getFilter() -> " . $e->getMessage());

            return null;

        } finally {

            $db = null;
        }
    }

    public static function add(AdopcionVo $adopcion): ?AdopcionVo
    {
        $sql = 'INSERT INTO ADOPCIONES
                (fecha_adopcion, observaciones, id_usuario, id_animal, id_refugio, id_solicitud)
                VALUES
                (:fecha_adopcion, :observaciones, :id_usuario, :id_animal, :id_refugio, :id_solicitud)';

        $db = null;
        $result = null;

        try {
            $db = self::getConnection();
            $stmt = $db->prepare($sql);

            $stmt->bindValue(':fecha_adopcion', $adopcion->getFechaAdopcion(), PDO::PARAM_STR);
            $stmt->bindValue(':observaciones', $adopcion->getObservaciones(), PDO::PARAM_STR);
            $stmt->bindValue(':id_usuario', $adopcion->getIdUsuario(), PDO::PARAM_INT);
            $stmt->bindValue(':id_animal', $adopcion->getIdAnimal(), PDO::PARAM_INT);
            $stmt->bindValue(':id_refugio', $adopcion->getIdRefugio(), PDO::PARAM_INT);
            $stmt->bindValue(':id_solicitud', $adopcion->getIdSolicitud(), PDO::PARAM_INT);

            $stmt->execute();

            $adopcion->setIdAdopcion((int) $db->lastInsertId());

            $result = $adopcion;

        } catch (PDOException $e) {

            error_log($e->getMessage());
            $result = null;

        } finally {

            $db = null;
        }

        return $result;
    }

    // public static function add(AdopcionVo $adopcion): ?AdopcionVo
    // {
    //     $sql = 'INSERT INTO ADOPCIONES 
    //             (fecha_adopcion, observaciones, id_usuario, id_animal, id_refugio, id_solicitud) 
    //             VALUES (NOW(), :obs, :id_u, :id_a, :id_r, :id_s)';
    //     $db = null;

    //     try {
    //         $db = self::getConnection();
    //         $stmt = $db->prepare($sql);
    //         $stmt->bindValue(':obs', $adopcion->getObservaciones(), PDO::PARAM_STR);
    //         $stmt->bindValue(':id_u', $adopcion->getIdUsuario(), PDO::PARAM_INT);
    //         $stmt->bindValue(':id_a', $adopcion->getIdAnimal(), PDO::PARAM_INT);
    //         $stmt->bindValue(':id_r', $adopcion->getIdRefugio(), PDO::PARAM_INT);
    //         $stmt->bindValue(':id_s', $adopcion->getIdSolicitud(), PDO::PARAM_INT);

    //         $stmt->execute();
    //         $adopcion->setIdAdopcion((int)$db->lastInsertId());
    //         return $adopcion;
    //     } catch (PDOException $e) {
    //         error_log("AdopcionModel::add -> " . $e->getMessage());
    //         return null;
    //     } finally {
    //         $db = null;
    //     }
    // }

    public static function delete(int $id): bool
    {
        $sql = 'DELETE FROM ADOPCIONES
            WHERE id_adopcion = :id_adopcion';

        $db = null;
        $result = false;

        try {
            $db = self::getConnection();
            $stmt = $db->prepare($sql);
            $stmt->bindValue(':id_adopcion', $id, PDO::PARAM_INT);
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