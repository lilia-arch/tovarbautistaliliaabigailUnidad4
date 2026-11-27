<?php

class Conexion {

    public function getConexion() {

        $host = getenv("DB_HOST");
        $dbname = getenv("DB_NAME");
        $usuario = getenv("DB_USER");
        $contrasena = getenv("DB_PASSWORD");

        try {

            $conexion = new PDO(
                "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
                $usuario,
                $contrasena
            );

            $conexion->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );

            return $conexion;

        } catch (PDOException $e) {

            error_log($e->getMessage());
            throw $e;
        }
    }
}
