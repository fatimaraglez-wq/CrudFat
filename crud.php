<?php

    include "conexion.php";
    class crud extends conexion{
        public function guardar($nombre){
            $conexion = parent::conectar();
            $sql = "INSERT INTO t_nombres (nombres)
                    VALUES('$nombre')";
            $respuesta = mysqli_query($conexion,$sql);
            return $respuesta;
        }

        public function mostrar(){
            $conexion = parent::conectar();
            $sql="SELECT*FROM t_nombres";
            $respuesta=mysqli_query($conexion,$sql);
            return mysqli_fetch_all(
                $respuesta,
                MYSQLI_ASSOC);
            
        }

        public function eliminar($id){
            $conexion =parent::conectar();
            $sql="DELETE FROM t_nombres
                  WHERE id= $id";
            $resultado=mysqli_query($conexion,$sql);
            return $resultado;
        }
        public function actualizar($id, $nombre){
            $conexion = parent::conectar();
            $sql = "UPDATE t_nombres SET nombres='$nombre' 
                    WHERE id='$id'";
            $respuesta = mysqli_query($conexion, $sql);
            return $respuesta;
        }

    }
?>  