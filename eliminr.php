<?php
    require_once "conexion.php";

    if($_SERVER["REQUEST_METHOD"]!== "POST"){
        http_response_code(405);
        exit("Metodo no permitido");
    }

    $id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

    if(!$id || $id<1){
        exit("ID no valido");
    }

    $sql = "DELETE FROM encuestados WHERE id = ?";
    $consulta = $cconexion->prepare($sql);
    $consulta->execute([$id]);

    header("Location: listar.php");
    exit;
?>