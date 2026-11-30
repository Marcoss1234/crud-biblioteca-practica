<?php
namespace App\Bd;

use \PDO;
use \PDOException;
use \PDOStatement;

// Tabla: generos (id, nombre UNIQUE, color)
// Es la tabla "secundaria" (en el crud4 era Categoria). Solo el admin la gestiona.
class Genero extends Conexion
{
    // Un atributo por columna (menos el id autoincrement, que no hace falta para insertar)
    private string $nombre;
    private string $color;

    // --- Igual en todas las clases ---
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

    // ---------- CREATE (método de objeto: usa $this->...) ----------
    public function crear(): void
    {
        $q = "insert into generos(nombre, color) values(:n, :c)";
        self::executeQuery($q, [':n' => $this->nombre, ':c' => $this->color]);
    }

    // ---------- READ (métodos static: devuelven array de objetos) ----------
    public static function read(): array
    {
        $q = "select * from generos order by nombre";
        $stmt = self::executeQuery($q, [], true);
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    public static function getGeneroById(int $id): array
    {
        $q = "select * from generos where id=:i";
        $stmt = self::executeQuery($q, [':i' => $id], true);
        return $stmt->fetchAll(PDO::FETCH_OBJ);   // array vacío si no existe -> se comprueba con count()
    }

    // Solo los ids [1,2,3...]: para VALIDAR que el género elegido en el <select> existe
    public static function getIdGeneros(): array
    {
        $q = "select id from generos";
        $stmt = self::executeQuery($q, [], true);
        $ids = [];
        foreach ($stmt->fetchAll(PDO::FETCH_OBJ) as $dato) {
            $ids[] = $dato->id;
        }
        return $ids;
    }

    // ¿Ya existe un género con ese nombre? (nombre es UNIQUE)
    // Al CREAR se llama sin $id (-1, no excluye a nadie). Al EDITAR se pasa su $id para no chocar consigo mismo.
    public static function existeGenero(string $nombre, int $id = -1): bool
    {
        $q = "select 1 from generos where nombre=:n AND id!=:i";
        $stmt = self::executeQuery($q, [':n' => $nombre, ':i' => $id], true);
        return count($stmt->fetchAll(PDO::FETCH_OBJ)) != 0;
    }

    // ---------- UPDATE ----------
    public function update(int $id): void
    {
        $q = "update generos set nombre=:n, color=:c where id=:i";
        self::executeQuery($q, [':n' => $this->nombre, ':c' => $this->color, ':i' => $id]);
    }

    // ---------- DELETE ----------
    // OJO: la FK tiene ON DELETE CASCADE -> al borrar un género se borran sus libros.
    public static function delete(int $id): void
    {
        $q = "delete from generos where id=:i";
        self::executeQuery($q, [':i' => $id]);
    }

    // ---------- Setters que devuelven self (para encadenar: (new Genero)->setNombre()->setColor()->crear()) ----------
    public function setNombre(string $nombre): self
    {
        $this->nombre = $nombre;
        return $this;
    }

    public function setColor(string $color): self
    {
        $this->color = $color;
        return $this;
    }
}
