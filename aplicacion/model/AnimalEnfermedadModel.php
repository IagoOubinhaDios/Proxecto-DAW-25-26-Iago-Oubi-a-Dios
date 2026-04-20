<?php

namespace model;

use model\vo\AnimalEnfermedadVo;
use PDO;
use PDOException;

class AnimalEnfermedadModel extends Model
{
    public static function getByAnimal(int $idAnimal): array
    {
        $sql = 'SELECT * FROM ANIMAL_ENFERMEDAD WHERE id_animal = :id';
        $db = null;
        $results = [];

        try {
            $db = self::getConnection();
            $stmt = $db->prepare($sql);
            $stmt->bindValue(':id', $idAnimal, PDO::PARAM_INT);
            $stmt->execute();

            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $results[] = AnimalEnfermedadVo::fromArray($row);
            }
        } catch (PDOException $e) {
            error_log($e->getMessage());
        } finally {
            $db = null;
        }
        return $results;
    }

    public static function add(AnimalEnfermedadVo $rel): ?AnimalEnfermedadVo
    {
        $sql = 'INSERT INTO ANIMAL_ENFERMEDAD (id_animal, id_enfermedad, fecha_diagnostico, estado, observaciones) 
                VALUES (:id_a, :id_e, :fecha, :est, :obs)';
        $db = null;

        try {
            $db = self::getConnection();
            $stmt = $db->prepare($sql);
            $stmt->bindValue(':id_a', $rel->getIdAnimal(), PDO::PARAM_INT);
            $stmt->bindValue(':id_e', $rel->getIdEnfermedad(), PDO::PARAM_INT);
            $stmt->bindValue(':fecha', $rel->getFechaDiagnostico() ?? date('Y-m-d'), PDO::PARAM_STR);
            $stmt->bindValue(':est', $rel->getEstado(), PDO::PARAM_STR);
            $stmt->bindValue(':obs', $rel->getObservaciones(), PDO::PARAM_STR);

            if ($stmt->execute()) {
                return $rel;
            }
            return null;
        } catch (PDOException $e) {
            error_log("AnimalEnfermedadModel::add -> " . $e->getMessage());
            return null;
        } finally {
            $db = null;
        }
    }

    // public static function add(AnimalEnfermedadVo $rel): bool
    // {
    //     $sql = 'INSERT INTO ANIMAL_ENFERMEDAD (id_animal, id_enfermedad, fecha_diagnostico, estado, observaciones) 
    //             VALUES (:id_a, :id_e, :fecha, :est, :obs)';
    //     $db = null;

    //     try {
    //         $db = self::getConnection();
    //         $stmt = $db->prepare($sql);
    //         $stmt->bindValue(':id_a', $rel->getIdAnimal(), PDO::PARAM_INT);
    //         $stmt->bindValue(':id_e', $rel->getIdEnfermedad(), PDO::PARAM_INT);
    //         $stmt->bindValue(':fecha', $rel->getFechaDiagnostico(), PDO::PARAM_STR);
    //         $stmt->bindValue(':est', $rel->getEstado(), PDO::PARAM_STR);
    //         $stmt->bindValue(':obs', $rel->getObservaciones(), PDO::PARAM_STR);

    //         return $stmt->execute();
    //     } catch (PDOException $e) {
    //         error_log($e->getMessage());
    //         return false;
    //     } finally {
    //         $db = null;
    //     }
    // }
}