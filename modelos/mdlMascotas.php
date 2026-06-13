<?php
require_once "conexion.php";

class ModeloMascota
{
    # Función para insertar una nueva mascota
    public static function guardarMascota($data)
    {
        $stm = Conexion::conectar()->prepare("INSERT INTO mascotas (nombre, especie, raza, edad_meses, peso_kg, nombre_dueno)
                                                VALUES (:nombre, :especie, :raza, :edad_meses, :peso_kg, :nombre_dueno)");

        $stm->bindParam(":nombre",       $data["nombre"],       PDO::PARAM_STR);
        $stm->bindParam(":especie",      $data["especie"],      PDO::PARAM_STR);
        $stm->bindParam(":raza",         $data["raza"],         PDO::PARAM_STR);
        $stm->bindParam(":edad_meses",   $data["edad_meses"],   PDO::PARAM_STR);
        $stm->bindParam(":peso_kg",      $data["peso_kg"],      PDO::PARAM_STR);
        $stm->bindParam(":nombre_dueno", $data["nombre_dueno"], PDO::PARAM_STR);

        if ($stm->execute()) {
            return "OK";
        } else {
            return "Error";
        }
    }

    # Función para consultar todas las mascotas de la base de datos
    public static function traerDatosMascotas()
    {
        $stm = Conexion::conectar()->prepare("SELECT * FROM mascotas");
        $stm->execute();
        return $stm->fetchAll();
    }
}
