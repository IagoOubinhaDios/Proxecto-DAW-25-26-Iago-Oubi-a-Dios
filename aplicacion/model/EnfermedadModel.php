<?php

namespace model;

use model\vo\EnfermedadVo;
use PDO;
use PDOException;

class EnfermedadModel extends Model
{
    public static function getFilter(): array
    {
        $sql = 'SELECT * FROM ENFERMEDADES';
        $db = null;
        $results = [];

        try {
            $db = self::getConnection();
            $stmt = $db->query($sql);
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $results[] = EnfermedadVo::fromArray($row);
            }
        } catch (PDOException $e) {
            error_log($e->getMessage());
        } finally {
            $db = null;
        }
        return $results;
    }

    public static function add(EnfermedadVo $enf): ?EnfermedadVo
    {
        $sql = 'INSERT INTO ENFERMEDADES (nombre, descripcion, tratamiento, contagiosa) 
                VALUES (:nom, :desc, :trat, :cont)';
        $db = null;

        try {
            $db = self::getConnection();
            $stmt = $db->prepare($sql);
            $stmt->bindValue(':nom', $enf->getNombre(), PDO::PARAM_STR);
            $stmt->bindValue(':desc', $enf->getDescripcion(), PDO::PARAM_STR);
            $stmt->bindValue(':trat', $enf->getTratamiento(), PDO::PARAM_STR);
            $stmt->bindValue(':cont', $enf->isContagiosa(), PDO::PARAM_BOOL);

            $stmt->execute();
            $enf->setIdEnfermedad((int)$db->lastInsertId());
            return $enf;
        } catch (PDOException $e) {
            error_log($e->getMessage());
            return null;
        } finally {
            $db = null;
        }
    }

    public static function delete(int $id): bool
    {
        $sql = 'DELETE FROM ENFERMEDADES
            WHERE id_enfermedad = :id_enfermedad';

        $db = null;
        $result = false;

        try {
            $db = self::getConnection();
            $stmt = $db->prepare($sql);
            $stmt->bindValue(':id_enfermedad', $id, PDO::PARAM_INT);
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