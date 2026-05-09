<?php

namespace model;

use model\vo\AdopcionVo;
use PDO;
use PDOException;

class AdopcionModel extends Model
{
    public static function getFilter(): array
    {
        $sql = 'SELECT * FROM ADOPCIONES';
        $db = null;
        $results = [];

        try {
            $db = self::getConnection();
            $stmt = $db->query($sql);
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $results[] = AdopcionVo::fromArray($row);
            }
        } catch (PDOException $e) {
            error_log("AdopcionModel::getFilter -> " . $e->getMessage());
        } finally {
            $db = null;
        }

        return $results;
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

            $adopcion->setIdAdopcion((int)$db->lastInsertId());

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