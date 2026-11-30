<?php

use App\Bd\Libro;
use App\Bd\Usuario;

session_start();
function salir()
{
    header("Location:admin.php");
    exit;
}
if(!isset($_SESSION['email'])){
    salir();
}
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    salir();
}
//hemos mandado un id de libro a borrar
//necesitamos comprobar que el libro le pertenece al usuario
//logeado
require __DIR__."/../../../vendor/autoload.php";
$userId=Usuario::getIdUserByEmail($_SESSION['email']);
$arrayLibro=Libro::libroPerteneceUsuario($userId, $id);
if(count($arrayLibro)==0){
    //estamos intentando borrar un libro que NO nos pertenece
    header("Location:prohibido.php");
    exit;
}
//Todo fue bien vamos a borrar
Libro::borrar($id);
//borro imagen si NO es default.jpg;
$portada=$arrayLibro[0]->portada; // /imagenes/nombre.jpg
if(basename($portada)!='default.jpg'){
    unlink("./..$portada");
}
$_SESSION['mensaje']="Libro eliminado";
salir();

