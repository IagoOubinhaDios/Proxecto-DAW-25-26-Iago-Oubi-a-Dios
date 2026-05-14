<?php

namespace model;

use model\vo\AnimalVo;
use PDO;
use PDOException;

class AnimalModel extends Model
{
    public static function get(int $id): ?AnimalVo
    {
        $sql = 'SELECT * FROM ANIMALES WHERE id_animal = :id';
        $db = null;
        $result = null;

        try {
            $db = self::getConnection();
            $stmt = $db->prepare($sql);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();

            $data = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($data !== false) {
                $result = AnimalVo::fromArray($data);
            }
        } catch (PDOException $e) {
            error_log("AnimalModel::get -> " . $e->getMessage());
        } finally {
            $db = null;
        }

        return $result;
    }

    /**
     * Obtiene todos los animales asociados a un refugio específico.
     * * @param int $idRefugio Identificador del refugio
     * @return array Lista de objetos AnimalVo
     */
    public static function getByRefugioId(int $idRefugio): array
    {
        $sql = 'SELECT * FROM ANIMALES WHERE id_refugio = :id_r';
        $db = null;
        $results = [];

        try {
            $db = self::getConnection();
            $stmt = $db->prepare($sql);
            $stmt->bindValue(':id_r', $idRefugio, PDO::PARAM_INT);
            $stmt->execute();

            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $results[] = AnimalVo::fromArray($row);
            }
        } catch (PDOException $e) {
            error_log("AnimalModel::getByRefugioId -> " . $e->getMessage());
        } finally {
            $db = null;
        }

        return $results;
    }

    public static function getFilter(array $filters = []): ?array
    {
        $sql = "SELECT * FROM ANIMALES WHERE estado = 'Disponible'";

        // Filtro por id
        if (!empty($filters['id_animal'])) {
            $sql .= " AND id_animal = :id_animal";
            $params[':id_animal'] = $filters['id_animal'];
        }

        // Filtro por nombre
        if (!empty($filters['nombre'])) {
            $sql .= " AND nombre LIKE :nombre";
            $params[':nombre'] = "%" . $filters['nombre'] . "%";
        }

        // Filtro por raza
        if (!empty($filters['raza'])) {
            $sql .= " AND raza LIKE :raza";
            $params[':raza'] = "%" . $filters['raza'] . "%";
        }

        // Filtro por peso
        if (!empty($filters['peso'])) {
            $sql .= " AND peso <= :peso";
            $params[':peso'] = $filters['peso'];
        }

        // Filtro por tamaño
        if (!empty($filters['tamano'])) {
            $sql .= " AND tamano = :tamano";
            $params[':tamano'] = $filters['tamano'];
        }

        // Filtro por refugio
        if (!empty($filters['id_refugio'])) {
            $sql .= " AND id_refugio = :id_refugio";
            $params[':id_refugio'] = $filters['id_refugio'];
        }

        // Filtro por edad
        if (!empty($filters['edad'])) {
            $sql .= " AND edad <= :edad";
            $params[':edad'] = $filters['edad'];
        }

        // Filtro por especie
        if (!empty($filters['especie'])) {
            $sql .= " AND especie LIKE :especie";
            $params[':especie'] = "%" . $filters['especie'] . "%";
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
                $results[] = AnimalVo::fromArray($row);
            }

        } catch (PDOException $e) {
            error_log($e->getMessage());
            return null;
        } finally {
            $db = null;
        }

        return $results;
    }



    public static function add(AnimalVo $animal): ?AnimalVo
    {
        $sql = 'INSERT INTO ANIMALES 
                (nombre, especie, raza, sexo, edad, tamano, peso, descripcion, estado, fecha_publicacion, id_refugio) 
                VALUES 
                (:nombre, :especie, :raza, :sexo, :edad, :tamano, :peso, :descripcion, :estado, NOW(), :id_refugio)';
        $db = null;

        try {
            $db = self::getConnection();
            $stmt = $db->prepare($sql);

            $stmt->bindValue(':nombre', $animal->getNombre(), PDO::PARAM_STR);
            $stmt->bindValue(':especie', $animal->getEspecie(), PDO::PARAM_STR);
            $stmt->bindValue(':raza', $animal->getRaza(), PDO::PARAM_STR);
            $stmt->bindValue(':sexo', $animal->getSexo(), PDO::PARAM_STR);
            $stmt->bindValue(':edad', $animal->getEdad(), PDO::PARAM_INT);
            $stmt->bindValue(':tamano', $animal->getTamano(), PDO::PARAM_STR);
            $stmt->bindValue(':peso', $animal->getPeso(), PDO::PARAM_STR);
            $stmt->bindValue(':descripcion', $animal->getDescripcion(), PDO::PARAM_STR);
            $stmt->bindValue(':estado', $animal->getEstado(), PDO::PARAM_STR);
            $stmt->bindValue(':id_refugio', $animal->getIdRefugio(), PDO::PARAM_INT);

            $stmt->execute();
            $animal->setIdAnimal((int) $db->lastInsertId());
            return $animal;
        } catch (PDOException $e) {
            error_log("AnimalModel::add -> " . $e->getMessage());
            return null;
        } finally {
            $db = null;
        }
    }

    public static function delete(int $id): bool
    {
        $sql = 'DELETE FROM ANIMALES WHERE id_animal = :id';
        $db = null;
        try {
            $db = self::getConnection();
            $stmt = $db->prepare($sql);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log($e->getMessage());
            return false;
        } finally {
            $db = null;
        }
    }
}