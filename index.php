
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD</title>
</head>
<body>
<?php
    include"crud.php"
?>
    <h2>Escribe tu nombre  actualiza o elimina </h2>
     
    <form action="guardar.php" method="POST">
        
        
        <input type="text" placeholder="Escribe tu nombre" name="nombre" id="nombre">
        <br>

    <!-- <a href="agregar.php">Nuevo registro</a> -->
    <table>
        <tr>
            <th>Nombre</th>
            <th>Eliminar</th>
            <th>Actualizar</th>
        </tr>
        <?php 
            $crud = new crud();
            $datos =$crud-> mostrar();
            foreach($datos as $dato):
                $id=$dato['id'];
         ?>
        
        <tr>
            <td><?php echo $dato['nombres']; ?></td>
            <td><a href="eliminar.php?id=<?php echo $id; ?>">Eliminar</a></td>
            <td><a href="actualizar.php?id=<?php echo $id; ?>">Actualizar</a></td>
        </tr>
        <?php 
            endforeach;
        ?>



    </table>
    <button>Enviar</button>

    </form>
   
    
</body>
</html>