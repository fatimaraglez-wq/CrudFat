<?php
    include "crud.php";

    $id = $_POST['id'];
    $nombre = $_POST['nombre'];

    $crud = new crud();

    if ($crud->actualizar($id, $nombre)) {
        header("location:index.php");
    } else {
        echo "No se pudo actualizar";
    }
?>