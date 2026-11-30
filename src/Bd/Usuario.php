<?php
namespace App\Bd;

use \PDO;
use \PDOException;
use \PDOStatement;

// Tabla: usuarios (id, email, password, perfil)  -> perfil 1 = admin, 0 = normal
class Usuario extends Conexion
{
    // executeQuery: SE COPIA IGUAL en todas las clases modelo.
    // Prepara la consulta, la ejecuta con los parámetros y, si $devolverAlgo es true, devuelve el $stmt para hacer fetchAll.
    private static function executeQuery(string $q, array $opciones = [], bool $devolverAlgo = false): bool|PDOStatement
    {
        $stmt = parent::getConexion()->prepare($q);
        try {
            $stmt->execute($opciones);
            return $devolverAlgo ? $stmt : false;
        } catch (PDOException $ex) {
            throw new PDOException("Error al ejecutar consulta: " . $ex->getMessage());
        }
    }

    // LOGIN: devuelve el perfil (0 o 1) si email y password son correctos, o -1 si no.
    // La password de la BD está cifrada (bcrypt) -> se comprueba con password_verify, NUNCA comparando con ==
    public static function esLoginValido(string $email, string $pass): int
    {
        $q = "select password, perfil from usuarios where email=:e";
        $stmt = self::executeQuery($q, [':e' => $email], true);
        $datos = $stmt->fetchAll(PDO::FETCH_OBJ);
        if (count($datos) > 0) {
            return password_verify($pass, $datos[0]->password) ? $datos[0]->perfil : -1;
        }
        return -1;
    }

    // Para saber el id del usuario logueado (en la sesión solo guardamos el email)
    public static function getIdUserByEmail(string $email): int
    {
        $q = "select id from usuarios where email=:e";
        $stmt = self::executeQuery($q, [':e' => $email], true);
        return $stmt->fetchAll(PDO::FETCH_OBJ)[0]->id;
    }
}
