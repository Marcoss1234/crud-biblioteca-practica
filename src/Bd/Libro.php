<?php
namespace App\Bd;

use \PDO;
use \PDOException;
use \PDOStatement;

// Tabla: libros (id, titulo, sinopsis, disponible 'Si'/'No', portada, created_at, updated_at, genero_id, usuario_id)
// Es la tabla "principal" (en el crud4 era Articulo). Cada usuario gestiona SOLO sus libros.
class Libro extends Conexion
{
    private string $titulo;
    private string $sinopsis;
    private string $disponible;
    private string $portada;
    private int $genero_id;
    private int $usuario_id;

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

    // ---------- CREATE ----------
    public function create(): void
    {
        $q = "insert into libros(titulo, sinopsis, disponible, portada, genero_id, usuario_id)
              values(:t, :s, :d, :p, :gi, :ui)";
        self::executeQuery($q, [
            ':t'  => $this->titulo,
            ':s'  => $this->sinopsis,
            ':d'  => $this->disponible,
            ':p'  => $this->portada,
            ':gi' => $this->genero_id,
            ':ui' => $this->usuario_id
        ]);
    }

    // ---------- READ ----------
    // Página de inicio: solo los disponibles, con JOIN para traer nombre/color del género y email del usuario.
    // libros.* + las columnas que quiero de las otras tablas. En la vista: $item->titulo, $item->nombre, $item->color, $item->email
    public static function devolverLibrosInicio(): array
    {
        $q = "select libros.*, nombre, color, email from libros
              join usuarios on usuarios.id = libros.usuario_id
              join generos  on generos.id  = libros.genero_id
              where disponible='Si' order by created_at desc";
        $stmt = self::executeQuery($q, [], true);
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    // Panel del usuario: solo SUS libros (los filtro por el email de la sesión)
    public static function getLibrosByEmail(string $email): array
    {
        $q = "select libros.*, nombre, color from libros
              join usuarios on usuarios.id = libros.usuario_id
              join generos  on generos.id  = libros.genero_id
              where email=:e order by created_at desc";
        $stmt = self::executeQuery($q, [':e' => $email], true);
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    // SEGURIDAD: antes de editar o borrar compruebo que el libro es del usuario logueado.
    // Devuelve el libro en un array (vacío si no es suyo o no existe).
    public static function libroPerteneceUsuario(int $id_usuario, int $id_libro): array
    {
        $q = "select * from libros where usuario_id=:u AND id=:i";
        $stmt = self::executeQuery($q, [':u' => $id_usuario, ':i' => $id_libro], true);
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    // ---------- UPDATE (el usuario_id no cambia) ----------
    public function update(int $id): void
    {
        $q = "update libros set titulo=:t, sinopsis=:s, disponible=:d, portada=:p, genero_id=:gi where id=:i";
        self::executeQuery($q, [
            ':t'  => $this->titulo,
            ':s'  => $this->sinopsis,
            ':d'  => $this->disponible,
            ':p'  => $this->portada,
            ':gi' => $this->genero_id,
            ':i'  => $id
        ]);
    }

    // ---------- DELETE ----------
    public static function borrar(int $id): void
    {
        $q = "delete from libros where id=:i";
        self::executeQuery($q, [':i' => $id]);
    }

    // ---------- Setters que devuelven self ----------
    public function setTitulo(string $titulo): self
    {
        $this->titulo = $titulo;
        return $this;
    }

    public function setSinopsis(string $sinopsis): self
    {
        $this->sinopsis = $sinopsis;
        return $this;
    }

    public function setDisponible(string $disponible): self
    {
        $this->disponible = $disponible;
        return $this;
    }

    public function setPortada(string $portada): self
    {
        $this->portada = $portada;
        return $this;
    }

    public function setGenero_id(int $genero_id): self
    {
        $this->genero_id = $genero_id;
        return $this;
    }

    public function setUsuario_id(int $usuario_id): self
    {
        $this->usuario_id = $usuario_id;
        return $this;
    }
}
