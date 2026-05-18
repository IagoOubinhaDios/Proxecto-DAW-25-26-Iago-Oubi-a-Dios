<?php

namespace model;

use model\vo\SolicitudVo;
use PDO;
use PDOException;

class SolicitudModel extends Model
{
    public static function getById(int $id): ?SolicitudVo
    {
        $sql = 'SELECT * FROM SOLICITUDES WHERE id_solicitud = :id';
        $db = null;
        $result = null;
        try {
            $db = self::getConnection();
            $stmt = $db->prepare($sql);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            $data = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($data)
                $result = SolicitudVo::fromArray($data);
        } catch (PDOException $e) {
            error_log($e->getMessage());
        } finally {
            $db = null;
        }
        return $result;
    }

    public static function getByIdRefugio(int $idRefugio): ?array
    {
        $sql = 'SELECT 
            s.*,
            u.nombre AS nombre_usuario,
            a.nombre AS nombre_animal
        FROM SOLICITUDES s
        INNER JOIN USUARIOS u
            ON s.id_usuario = u.id_usuario
        INNER JOIN ANIMALES a
            ON s.id_animal = a.id_animal
        WHERE s.id_refugio = :id';

        $db = null;
        $results = [];

        try {
            $db = self::getConnection();
            $stmt = $db->prepare($sql);
            $stmt->bindValue(':id', $idRefugio, PDO::PARAM_INT);
            $stmt->execute();
            $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log($e->getMessage());
        } finally {
            $db = null;
        }
        return $results;
    }

    /**
     * Actualiza los datos de una solicitud existente (usualmente el estado o la cita).
     * * @param SolicitudVo $solicitud Objeto con los datos actualizados
     * @return bool True si la operación tuvo éxito
     */
    public static function update(SolicitudVo $solicitud): bool
    {
        $sql = 'UPDATE SOLICITUDES 
                SET estado = :estado, 
                    mensaje = :mensaje, 
                    fecha_cita = :fecha_cita,
                    telefono = :telefono,
                    direccion = :direccion
                WHERE id_solicitud = :id';
        $db = null;
        $result = false;

        try {
            $db = self::getConnection();
            $stmt = $db->prepare($sql);

            $stmt->bindValue(':estado', $solicitud->getEstado(), PDO::PARAM_STR);
            $stmt->bindValue(':mensaje', $solicitud->getMensaje(), PDO::PARAM_STR);
            $stmt->bindValue(':fecha_cita', $solicitud->getFechaCita(), PDO::PARAM_STR);
            $stmt->bindValue(':telefono', $solicitud->getTelefono(), PDO::PARAM_STR);
            $stmt->bindValue(':direccion', $solicitud->getDireccion(), PDO::PARAM_STR);
            $stmt->bindValue(':id', $solicitud->getIdSolicitud(), PDO::PARAM_INT);

            $result = $stmt->execute();
        } catch (PDOException $e) {
            error_log("SolicitudModel::update -> " . $e->getMessage());
        } finally {
            $db = null;
        }

        return $result;
    }

    public static function add(SolicitudVo $solicitud): ?SolicitudVo
    {
        $sql = "INSERT INTO SOLICITUDES
        (fecha_solicitud, estado, mensaje, nombre, apellidos, email, telefono, direccion, codigo_postal, fecha_cita, id_usuario, id_animal, id_refugio)
        VALUES
        (:fecha_solicitud, 'Pendiente', :mensaje, :nombre, :apellidos, :email, :telefono, :direccion, :codigo_postal, :fecha_cita, :id_usuario, :id_animal, :id_refugio)";

        $db = self::getConnection();

        try {
            $stmt = $db->prepare($sql);

            $stmt->bindValue(':fecha_solicitud', $solicitud->getFechaSolicitud(), PDO::PARAM_STR);
            $stmt->bindValue(':mensaje', $solicitud->getMensaje(), PDO::PARAM_STR);

            $stmt->bindValue(':nombre', $solicitud->getNombre(), PDO::PARAM_STR);
            $stmt->bindValue(':apellidos', $solicitud->getApellidos(), PDO::PARAM_STR);
            $stmt->bindValue(':email', $solicitud->getEmail(), PDO::PARAM_STR);
            $stmt->bindValue(':telefono', $solicitud->getTelefono(), PDO::PARAM_STR);
            $stmt->bindValue(':direccion', $solicitud->getDireccion(), PDO::PARAM_STR);
            $stmt->bindValue(':codigo_postal', $solicitud->getCodigoPostal(), PDO::PARAM_STR);

            $stmt->bindValue(':fecha_cita', $solicitud->getFechaCita(), PDO::PARAM_STR);

            $stmt->bindValue(':id_usuario', $solicitud->getIdUsuario(), PDO::PARAM_INT);
            $stmt->bindValue(':id_animal', $solicitud->getIdAnimal(), PDO::PARAM_INT);
            $stmt->bindValue(':id_refugio', $solicitud->getIdRefugio(), PDO::PARAM_INT);

            $stmt->execute();
            $solicitud->setIdSolicitud((int) $db->lastInsertId());
            return $solicitud;

        } catch (PDOException $e) {
            error_log("SolicitudModel::addSolicitud -> " . $e->getMessage());
            return null;
        } finally {
            $db = null;
        }
    }

    public static function updateEstado(int $id, string $nuevoEstado): bool
    {
        $sql = 'UPDATE SOLICITUDES SET estado = :estado WHERE id_solicitud = :id';
        $db = null;
        try {
            $db = self::getConnection();
            $stmt = $db->prepare($sql);
            $stmt->bindValue(':estado', $nuevoEstado, PDO::PARAM_STR);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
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
        $sql = 'DELETE FROM SOLICITUDES
            WHERE id_solicitud = :id_solicitud';

        $db = null;
        $result = false;

        try {
            $db = self::getConnection();
            $stmt = $db->prepare($sql);
            $stmt->bindValue(':id_solicitud', $id, PDO::PARAM_INT);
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