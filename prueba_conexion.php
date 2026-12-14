<?php
    require_once "conexion.php";
    
    try{
        $conexion->query("SELECT 1");
        echo "Conexion exitosa a MySQL";
    }catch(PDOException $e){
        echo "No se puso conectar a MySQL";
    }
?>