<?php
namespace model;
use Pdo;

abstract class Model
{
    protected static function getConnection()
    {
        $db = new PDO('mysql:host=mariadb; dbname=adopcion_animales;', 'root', 'bitnami');
        return $db;
    }

}