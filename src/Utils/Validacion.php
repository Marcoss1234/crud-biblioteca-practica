<?php
namespace App\Utils;

use App\Bd\Genero;
use App\Bd\Usuario;

// Todas las validaciones. Patrón: si falla, guarda el mensaje en $_SESSION['err_campo'] y devuelve false.
abstract class Validacion
{
    // Anti-XSS: quita espacios y convierte < > " ' en texto inofensivo
    public static function sanearCadena(string $cadena): string
    {
        return htmlspecialchars(trim($cadena));
    }

    // $n = nombre del campo (para el error err_$n), $v = valor
    public static function longitudCadenaValida(string $n, string $v, int $min, int $max): bool
    {
        if (strlen($v) < $min || strlen($v) > $max) {
            $_SESSION["err_$n"] = "*** Error, se esperaba una longitud entre $min y $max caracteres";
            return false;
        }
        return true;
    }

    public static function colorValido(string $color): bool
    {
        if (!preg_match('/^#[0-9A-Fa-f]{6}$/', $color)) {
            $_SESSION['err_color'] = "*** Error, color inválido o no seleccionado";
            return false;
        }
        return true;
    }

    public static function existeGenero(string $nombre, int $id = -1): bool
    {
        if (Genero::existeGenero($nombre, $id)) {
            $_SESSION['err_nombre'] = "*** Error \"$nombre\" ya está registrado";
            return true;
        }
        return false;
    }

    // El id elegido en el <select> tiene que estar entre los ids de la tabla generos
    public static function generoValido(int $genero): bool
    {
        if (!in_array($genero, Genero::getIdGeneros())) {
            $_SESSION['err_genero'] = "*** Error, género inválido o no seleccionado";
            return false;
        }
        return true;
    }

    public static function disponibleValido(string $disponible): bool
    {
        if (!in_array($disponible, ['Si', 'No'])) {
            $_SESSION['err_disponible'] = "*** Error, disponible inválido o no seleccionado";
            return false;
        }
        return true;
    }

    public static function imagenValida(string $tipo, int $size): bool
    {
        $tiposMimePermitidos = [
            'image/jpeg',
            'image/png',
            'image/gif',
            'image/webp',
            'image/svg+xml',
            'image/bmp',
            'image/tiff',
            'image/avif',
            'image/x-icon'
        ];
        if (!in_array($tipo, $tiposMimePermitidos)) {
            $_SESSION['err_portada'] = "*** Error, se esperaba un archivo de imagen";
            return false;
        }
        if ($size > 2000000) {
            $_SESSION['err_portada'] = "*** Error la imagen excede los 2Mb permitidos";
            return false;
        }
        return true;
    }

    // Devuelve el perfil (0/1) o -1 si el login es incorrecto
    public static function loginValido(string $email, string $pass): int
    {
        $perfil = Usuario::esLoginValido($email, $pass);
        if ($perfil == -1) {
            $_SESSION['err_login'] = "*** Error email o password incorrectos";
        }
        return $perfil;
    }

    // Se pone debajo de cada campo del formulario: si hay error lo pinta y lo borra
    public static function pintarError(string $nombre): void
    {
        if (isset($_SESSION[$nombre])) {
            echo "<p class='text-red-600 italic text-sm'>" . $_SESSION[$nombre] . "</p>";
            unset($_SESSION[$nombre]);
        }
    }
}
