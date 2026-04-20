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
}