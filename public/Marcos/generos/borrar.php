<?php

use App\Bd\Genero;

$id=filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if(!$id){
    header("Location: admin.php");
    exit;
}
session_start();
if (!isset($_SESSION['perfil']) || $_SESSION['perfil'] != 1) {
    header("Location:./../");
    exit;
}
require __DIR__."/../../../vendor/autoload.php";
Genero::delete($id);
$_SESSION['mensaje']="Genero eliminada.";
header("Location: admin.php");
