<?php

use App\Bd\Genero;
use App\Bd\Usuario;
use App\Bd\Libro;
use App\Utils\Navegacion;
use App\Utils\Validacion;

session_start();
if (!isset($_SESSION['email'])) {
    header("Location:admin.php");
    exit;
}
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    header("Location:admin.php");
    exit;
}
require __DIR__ . "/../../../vendor/autoload.php";
$user_id = Usuario::getIdUserByEmail($_SESSION['email']);
$arrayLibro=Libro::libroPerteneceUsuario($user_id, $id);
if(count($arrayLibro)==0){
    header("Location:prohibido.php");
    exit;
}

$generos = Genero::read();

$titulo = $arrayLibro[0]->titulo;
$sinopsis = $arrayLibro[0]->sinopsis;
$disponible = $arrayLibro[0]->disponible;
$genero_id = $arrayLibro[0]->genero_id;
$portadaLibro=$arrayLibro[0]->portada;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $titulo = Validacion::sanearCadena($_POST['titulo']);
    $sinopsis = Validacion::sanearCadena($_POST['sinopsis']);
    $genero_id = (int) $_POST['genero'];
    $disponible = $_POST['disponible'] ?? "error";
    $disponible = Validacion::sanearCadena($disponible);

    $errores = false;

    if (!Validacion::longitudCadenaValida('titulo', $titulo, 3, 200)) {
        $errores = true;
    }
    if (!Validacion::longitudCadenaValida('sinopsis', $sinopsis, 10, 250)) {
        $errores = true;
    }
    if (!Validacion::generoValido($genero_id)) {
        $errores = true;
    }
    if (!Validacion::disponibleValido($disponible)) {
        $errores = true;
    }

    //vamos a procesar la imagen
    $portada=$portadaLibro;
    if (is_uploaded_file($_FILES['portada']['tmp_name'])) {
        $file = $_FILES['portada'];
        //Nos han subido un fichero vamos a validarlo
        if (Validacion::imagenValida($file['type'], $file['size'])) {
            //el archivo esta correcto, es una imagenn y se ajusta al tamaño permitido
            $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            $portada = "/imagenes/" . uniqid() . ".$extension"; // /imagenes/12345asf.ico
            //movemos la imagen desde tempora a su ubicacion definitiva
            if (!move_uploaded_file($file['tmp_name'], "./..$portada")) {
                $_SESSION['err_portada'] = "Error, no se pudo guardar la imagen";
            }else{
                //se subio la nueva imagen, todo fue bien
                //borrare la antigua SALVO que sea default.png
                if(basename($portadaLibro)!='default.jpg'){
                    unlink("./..$portadaLibro");
                }
            }
        } else {
            $errores = true;
        }
    }

    if (!$errores) {
        //insertamos
        
        (new Libro)
            ->setTitulo($titulo)
            ->setGenero_id($genero_id)
            ->setSinopsis($sinopsis)
            ->setDisponible($disponible)
            ->setPortada($portada)
            ->update($id);
        $_SESSION['mensaje'] = "Libro modificado";
        header("Location:admin.php");
        exit;
    }
}
//para que recuerde si he marcado Si o No
$ckSi = ($disponible == 'Si') ? "checked" : "";
$ckNo = ($disponible == 'No') ? "checked" : "";



?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- CDN Tailwind css -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <!-- CDN Iconos FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css" integrity="sha512-QeR2VH+lsBE5LSAe1Q5EnTBbe7XTBubt8dG93Y7gidSgdMCr8nVqKcfKAMyN96SV8KDbZVTDXChatu5G2KQGzg==" crossorigin="anonymous" referrerpolicy="no-referrer">
    <title>Crear Libro</title>
</head>

<body>
    <?php Navegacion::pintarBarraNavegacion() ?>
    <form action="editar.php?id=<?= $id ?>" method="POST" enctype="multipart/form-data" class="mt-4 max-w-3xl mx-auto bg-white p-8 rounded-2xl shadow-lg border border-gray-100">

        <div class="mb-6">
            <label for="nombre" class="block text-sm font-semibold text-gray-700 mb-2">
                <i class="fas fa-heading text-indigo-500 mr-2"></i>
                Título del libro
            </label>
            <input
                type="text"
                name="titulo"
                id="nombre"
                value="<?= $titulo ?>"
                placeholder="Introduce el título del libro"
                class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition">
        </div>
        <?php Validacion::pintarError('err_titulo'); ?>

        <div class="mb-6">
            <label for="sinopsis" class="block text-sm font-semibold text-gray-700 mb-2">
                <i class="fas fa-align-left text-indigo-500 mr-2"></i>
                Sinopsis
            </label>
            <textarea
                name="sinopsis"
                id="sinopsis"
                rows="6"
                placeholder="Escribe el sinopsis del libro..."
                class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition resize-y"><?= $sinopsis ?></textarea>
        </div>
        <?php Validacion::pintarError('err_sinopsis'); ?>

        <div class="mb-6">
            <label for="genero" class="block text-sm font-semibold text-gray-700 mb-2">
                <i class="fas fa-tags text-indigo-500 mr-2"></i>
                Género
            </label>
            <select
                name="genero"
                id="genero"
                class="w-full px-4 py-3 rounded-lg border border-gray-300 bg-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition">
                <option value="">Selecciona una género</option>
                <?php foreach ($generos as $cat):
                    $seleccionado = ($cat->id == $genero_id) ? "selected" : "";
                ?>
                    <option value="<?= $cat->id ?>" <?= $seleccionado ?>><?= $cat->nombre ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <?php Validacion::pintarError('err_genero'); ?>

        <div class="mb-8">
            <span class="block text-sm font-semibold text-gray-700 mb-3">
                <i class="fas fa-globe text-indigo-500 mr-2"></i>
                ¿Disponible libro?
            </span>

            <div class="flex items-center gap-8">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input
                        type="radio"
                        name="disponible"
                        value="Si"
                        <?= $ckSi ?>
                        class="w-4 h-4 text-indigo-600 focus:ring-indigo-500">
                    <span class="text-sm text-gray-700">
                        <i class="fas fa-check-circle text-green-500 mr-1"></i>
                        Sí
                    </span>
                </label>

                <label class="flex items-center gap-2 cursor-pointer">
                    <input
                        type="radio"
                        name="disponible"
                        value="No"
                        <?= $ckNo ?>
                        class="w-4 h-4 text-indigo-600 focus:ring-indigo-500">
                    <span class="text-sm text-gray-700">
                        <i class="fas fa-eye-slash text-gray-400 mr-1"></i>
                        No
                    </span>
                </label>
            </div>
        </div>
        <?php Validacion::pintarError('err_disponible'); ?>
        <!-- Imagen -->
        <label for="" class="block text-sm font-semibold text-gray-700 mb-2">
            <i class="fas fa-image text-indigo-500 mr-2"></i>
            Imagen
        </label>
        <div class="w-full h-96 rounded bg-blue-100 relative">
            <input type="file" name="portada" accept="image/*" id="nimagen" class="hidden" />
            <label for="nimagen" class="absolute bottom-2 right-2 rounded-lg p-2 text-white bg-black font-semibold">
                <i class="fa-solid fa-upload mr-2"></i>SUBIR
            </label>
            <img src="<?= "./..$portadaLibro" ?>" class="w-full h-full object-cover rounded" id="preview" />

        </div>
        <?php Validacion::pintarError('err_portada') ?>


        <div class="flex flex-col sm:flex-row justify-end gap-3 border-t border-gray-100 pt-6">

            <a
                href="admin.php"
                class="px-6 py-3 rounded-lg border border-gray-300 text-gray-600 font-semibold text-center hover:bg-gray-100 transition">
                <i class="fas fa-times mr-2"></i>
                Cancelar
            </a>

            <button
                type="submit"
                class="px-6 py-3 rounded-lg bg-indigo-600 text-white font-semibold hover:bg-indigo-700 shadow-md shadow-indigo-200 transition">
                <i class="fas fa-plus-circle mr-2"></i>
                Editar libro
            </button>

        </div>

    </form>
    <script>
        const input = document.getElementById('nimagen');
        const preview = document.getElementById('preview');

        input.addEventListener('change', function() {
            const reader = new FileReader();

            reader.onload = function() {
                preview.src = reader.result;
            };

            reader.readAsDataURL(input.files[0]);
        });
    </script>
</body>

</html>