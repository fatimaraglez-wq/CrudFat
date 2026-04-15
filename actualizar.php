<?php
include "crud.php";
$crud = new crud();

$id = $_GET['id'];

// Obtener datos actuales
$conexion = $crud->conectar();
$sql = "SELECT * FROM t_nombres WHERE id='$id'";
$resultado = mysqli_query($conexion, $sql);
$datos = mysqli_fetch_assoc($resultado);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Actualizar</title>
</head>
<body>

<h2>Actualizar nombre</h2>

<form action="actualizar_proceso.php" method="POST">
    <input type="hidden" name="id" value="<?php echo $datos['id']; ?>">
    
    <input type="text" name="nombre" value="<?php echo $datos['nombres']; ?>">
    
    <br><br>
    <button>Actualizar</button>
</form>

</body>
</html>