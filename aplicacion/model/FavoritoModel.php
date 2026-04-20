<?php

namespace model;

use model\vo\FavoritoVo;
use PDO;
use PDOException;

class FavoritoModel extends Model
{

    /**
     * Obtiene todos los favoritos de un usuario específico.
     */
    public static function getByUsuarioId(int $idUsuario): array
    {
        $sql = 'SELECT * FROM FAVORITOS WHERE id_usuario = :id_u';
        $db = null;
        $results = [];
        try {
            $db = self::getConnection();
            $stmt = $db->prepare($sql);
            $stmt->bindValue(':id_u', $idUsuario, PDO::PARAM_INT);
            $stmt->execute();
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $results[] = FavoritoVo::fromArray($row);
            }
        } catch (PDOException $e) {
            error_log($e->getMessage());
        } finally { $db = null; }
        return $results;
    }

    /**
     * Añade un animal a favoritos de un usuario.
     * * @param FavoritoVo $fav Objeto con id_usuario e id_animal
     * @return FavoritoVo|null El objeto insertado o null si falla
     */
    public static function add(FavoritoVo $fav): ?FavoritoVo
    {
        $sql = 'INSERT INTO FAVORITOS (id_usuario, id_animal, fecha) VALUES (:id_u, :id_a, NOW())';
        $db = null;

        try {
            $db = self::getConnection();
            $stmt = $db->prepare($sql);
            $stmt->bindValue(':id_u', $fav->getIdUsuario(), PDO::PARAM_INT);
            $stmt->bindValue(':id_a', $fav->getIdAnimal(), PDO::PARAM_INT);

            if ($stmt->execute()) {
                return $fav;
            }
            return null;
        } catch (PDOException $e) {
            error_log("FavoritoModel::add -> " . $e->getMessage());
            return null;
        } finally {
            $db = null;
        }
    }

    // public static function add(FavoritoVo $fav): bool
    // {
    //     $sql = 'INSERT INTO FAVORITOS (id_usuario, id_animal, fecha) VALUES (:id_u, :id_a, NOW())';
    //     $db = null;
    //     try {
    //         $db = self::getConnection();
    //         $stmt = $db->prepare($sql);
    //         $stmt->bindValue(':id_u', $fav->getIdUsuario(), PDO::PARAM_INT);
    //         $stmt->bindValue(':id_a', $fav->getIdAnimal(), PDO::PARAM_INT);
    //         return $stmt->execute();
    //     } catch (PDOException $e) {
    //         error_log($e->getMessage());
    //         return false;
    //     } finally {
    //         $db = null;
    //     }
    // }

    public static function delete(int $idUsuario, int $idAnimal): bool
    {
        $sql = 'DELETE FROM FAVORITOS WHERE id_usuario = :id_u AND id_animal = :id_a';
        $db = null;
        try {
            $db = self::getConnection();
            $stmt = $db->prepare($sql);
            $stmt->bindValue(':id_u', $idUsuario, PDO::PARAM_INT);
            $stmt->bindValue(':id_a', $idAnimal, PDO::PARAM_INT);
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log($e->getMessage());
            return false;
        } finally {
            $db = null;
        }
    }
}