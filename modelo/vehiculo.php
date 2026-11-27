<?php
require_once __DIR__ . '/../core/Database.php';

class Vehiculo {
    private const NOMBRE_CLASE = 'Vehiculo';
    
    public $Id;
    public $Patente;
    public $Modelo;
    public $Anio;


    public function __construct() {
        // Constructor vacío para que FETCH_CLASS funcione correctamente
    }

    /**
     * Obtener todas las personas desde la BD
     * Usando FETCH_CLASS para mapear automáticamente a objetos Persona (ORM)
     */
    public static function obtenerTodas() {
        try {
            $db = Database::getInstance()->getConnection();
            $stmt = $db->prepare('SELECT Id, Patente, Modelo, Anio FROM vehiculo ORDER BY Id DESC');
            $stmt->execute();
            
            // PDO mapea automáticamente las columnas a las propiedades de la clase
            return $stmt->fetchAll(PDO::FETCH_CLASS, self::NOMBRE_CLASE);
        } catch (PDOException $v) {
            error_log("Error al obtener Vehiculos: " . $v->getMessage());
            return [];
        }
    }

    /**
     * Obtener una persona por ID
     * Usando FETCH_CLASS para mapear automáticamente a objeto Persona (ORM)
     */
    public static function obtenerPorId($Id) {
        try {
            $db = Database::getInstance()->getConnection();
            $stmt = $db->prepare('SELECT Id, Patente, Modelo, Anio FROM Vehiculos WHERE Id = :id');
            $stmt->execute([':id' => $Id]);
            
            // PDO mapea automáticamente las columnas a las propiedades de la clase
            $stmt->setFetchMode(PDO::FETCH_CLASS, self::NOMBRE_CLASE);
            return $stmt->fetch();
        } catch (PDOException $v) {
            error_log("Error al obtener Vehiculo: " . $v->getMessage());
            return null;
        }
    }

    /**
     * Agregar una nueva persona
     */
    public static function agregar($Patente, $Modelo, $Anio) {
        try {
            $db = Database::getInstance()->getConnection();
            $stmt = $db->prepare('INSERT INTO vehiculo (Patente, Modelo, Anio) VALUES (:patente, :modelo, :anio)');
            
            return $stmt->execute([
                ':patente' => $Patente,
                ':modelo' => $Modelo,
                ':anio' => $Anio,
               
            ]);
        } catch (PDOException $v) {
            error_log("Error al agregar Vehiculo: " . $v->getMessage());
            return false;
        }
    }

    /**
     * Editar una persona existente
     */
    public static function editar($Id, $Patente, $Modelo, $Anio) {
        try {
            $db = Database::getInstance()->getConnection();
            $stmt = $db->prepare('UPDATE Vehiculos SET Patente = :patente, Modelo = :modelo, Anio = :anio WHERE Id = :id');
            
            return $stmt->execute([
                ':id' => $Id,
                ':patente' => $Patente,
                ':modelo' => $Modelo,
                ':anio' => $Anio,
            ]);
        } catch (PDOException $v) {
            error_log("Error al editar Vehiculo: " . $v->getMessage());
            return false;
        }
    }

    /**
     * Eliminar una persona
     */
    public static function eliminar($Id) {
        try {
            $db = Database::getInstance()->getConnection();
            $stmt = $db->prepare('DELETE FROM Vehiculos WHERE Id = :id');
            
            return $stmt->execute([':id' => $Id]);
        } catch (PDOException $v) {
            error_log("Error al eliminar Vehiculo: " . $v->getMessage());
            return false;
        }
    }
}
?>
