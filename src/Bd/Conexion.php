<?php
// (1) namespace = "App\" (lo dice composer.json: "App\\": "src/") + la carpeta dentro de src (Bd)
namespace App\Bd;

// (2) PDO y PDOException son clases de PHP "de fuera" de nuestro namespace: se importan con use \...
use \PDO;
use \PDOException;

// (3) abstract: nadie hace "new Conexion". Las demás clases (Libro, Genero, Usuario) HEREDAN de ella.
abstract class Conexion
{
    // (4) static: una sola conexión compartida por todos. ?PDO = puede ser PDO o null. Empieza en null.
    private static ?PDO $conexion = null;

    // (5) protected: solo la usan las clases hijas (Libro::..., Genero::...).
    //     Si todavía no hay conexión la crea; si ya existe, devuelve la misma (singleton).
    protected static function getConexion(): PDO
    {
        if (self::$conexion == null) {
            self::setConexion();
        }
        return self::$conexion;
    }

    // (6) private: solo la usa getConexion. Aquí se conecta de verdad.
    private static function setConexion()
    {
        // (6a) Cargar el .env. Hay que darle la carpeta RAÍZ del proyecto (donde está el .env):
        //      __DIR__ = src/Bd  -> subo 1 = src  -> subo 2 = raíz.  Por eso dirname(__DIR__, 2)
        $dotenv = \Dotenv\Dotenv::createImmutable(dirname(__DIR__, 2));
        $dotenv->load();

        // (6b) Leer las claves. ¡Los nombres tienen que ser EXACTAMENTE los del .env!
        $usuario  = $_ENV['USUARIO'];
        $password = $_ENV['PASSWORD'];
        $dbname   = $_ENV['DBNAME'];
        $host     = $_ENV['HOST'];
        $puerto   = $_ENV['PORT'];

        // (6c) El DSN: "mysql:host=...;dbname=...;port=...;charset=utf8mb4" (separado por ; y sin espacios)
        $dsn = "mysql:host=$host;dbname=$dbname;port=$puerto;charset=utf8mb4";

        // (6d) Las 3 opciones que pone SIEMPRE el profe
        $opciones = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,  // si una consulta falla, lanza excepción
            PDO::ATTR_EMULATE_PREPARES => false,          // consultas preparadas de verdad (seguridad)
            PDO::ATTR_PERSISTENT => false
        ];

        // (6e) Conectar. Si falla, relanzamos la excepción con un mensaje nuestro.
        try {
            self::$conexion = new PDO($dsn, $usuario, $password, $opciones);
        } catch (PDOException $ex) {
            throw new PDOException("Error en la conexion: " . $ex->getMessage());
        }
    }
}
