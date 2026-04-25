<?php
include 'conexion.php';

if (isset($_GET['id'])) {
    $id_auto = intval($_GET['id']);
    $id_usuario = 1; 

   
    $sql = "DELETE FROM favoritos WHERE auto_id = $id_auto AND usuario_id = $id_usuario";
    
    if (mysqli_query($conexion, $sql)) {
        echo "success";
    } else {
        echo "error";
    }
}
?>