<?php
    include 'crud.php';
    $id = $_GET['id'];
    $crud = new crud();
    if($crud->eliminar($id)){
        header('location: index.php');
    }else{
        echo"no se pudo eliminar";
    }
?>