<?php
    require_once "conexion.php";

    if($_SERVER["REQUEST_METHOD"]==="POST"){
        $edad=trim($_POST["edad"] ?? "");
        $sexo=trim($_POST["sexo"] ?? "");
        $escolaridad=trim($_POST["escolaridad"] ?? "");
        $horasGral=trim($_POST["horasGral"] ?? "");
        $horasAppsProd=trim($_POST["horasAppsProd"] ?? "");
        $horasAppsNoProd=trim($_POST["horasAppsNoProd"] ?? "");

        $sql = "INSERT INTO encuestados
                (edad, sexo, escolaridad, horasGral, horasAppsProd, horasAppsNoProd)
                VALUES (?, ?, ?, ?, ?, ?)";

        try{
            $consulta=$conexion->prepare($sql);
            $consulta->execute([
                $edad,
                $sexo,
                $escolaridad,
                $horasGral,
                $horasAppsProd,
                $horasAppsNoProd
            ]);

            header("Location: listar.php");
            exit;
        }catch(PDOException $e){
            if ($e->getcode() === "23000"){
                exit("Ya respondiste con los mismos datos");
            }
            exit("No fue posible guardar el progreso");
        }
    }
?>