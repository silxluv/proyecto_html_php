<?php
    $servidor="localhost";
    $baseDatos="encuesta_moviles";
    // mucho cuidado en esta parte: en caso de usar diferentes credenciales, hay
    // que cambiarlas, si no, ya cagaste :v
    $usuario="root";
    $password="oscaryandremispapis";

    try{
        $conexion = new PDO(
            "mysql:host=$servidor;dbname=$baseDatos;charset=utf8mb4",
            $usuario,
            $password
        );
        $conexion->setAttribute(
            PDO::ATTR_ERRMODE,
            PDO::ERRMODE_EXCEPTION
        );
    }catch (PDOException $e){
        exit("Error al conectar con la base de datos");
    }
?>