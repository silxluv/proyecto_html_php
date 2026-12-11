<?php
    require_once "conexion.php";

    function e($valor){
        return htmlspecialchars(
            (string)$valor,
            ENT_QUOTES,
            "UTF-8"
        );
    }

    $id=filter_input(INPUT_GET,"id",FILTER_VALIDATE_INT);

    if(!$id || $id<1){
        exit("ID no valido");
    }

    $sql = "SELECT * FROM encuestados where id=?";
    $consulta=$conexion->prepare($sql);
    $consulta->execute([$id]);

    $encuestado = $consulta->fetch(PDO::FETCH_ASSOC);

    if(!$encuestado){
        exit("No se encontró a la persona encuestada o no respondió");
    }

    if($_SERVER["REQUEST_METHOD"]==="POST"){
        $edad=trim($_POST["edad"] ?? "");
        $sexo=trim($_POST["sexo"] ?? "");
        $escolaridad=trim($_POST["escolaridad"] ?? "");
        $horasGral=trim($_POST["horasGral"] ?? "");
        $horasAppsProd=trim($_POST["horasAppsProd"] ?? "");
        $horasAppsNoProd=trim($_POST["horasAppsNoProd"] ?? "");

        $sql = "UPDATE encuestados
                SET edad = ?, sexo = ?,
                escolaridad = ?, horasGral = ?,
                horasAppsProd = ?, horasAppsNoProd = ?
                WHERE id = ?";

        try{
            $consulta=$conexion->prepare($sql);
            $consulta->execute([
                $edad,
                $sexo,
                $escolaridad,
                $horasGral,
                $horasAppsProd,
                $horasAppsNoProd,
                $id
            ]);

            header("Location: listar.php");
            exit;
        }catch(PDOException $e){
            if ($e->getcode() === "23000"){
                exit("Ya se respondió con los mismos datos");
            }
            exit("No fue posible actualizar el registro");
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Editar respuesta</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h3>Editar una respuesta</h3>

    <form method="POST" class="formulario">
        <label class="etiqueta">Edad</label>
        <input type="text" name="edad" value="<?= e($encuestado["edad"]) ?>" required>
        <label class="etiqueta">Sexo</label>
        <input type="text" name="sexo" value="<?= e($encuestado["sexo"]) ?>" required>
        <label class="etiqueta">Escolaridad</label>
        <input type="text" name="escolaridad" value="<?= e($encuestado["escolaridad"]) ?>" required>
        <label class="etiqueta">Horas que pasas en el celular en general</label>
        <input type="text" name="horasGral" value="<?= e($encuestado["horasGral"]) ?>" required>
        <label class="etiqueta">Horas que pasas en apps productivas</label>
        <input type="text" name="horasAppsProd" value="<?= e($encuestado["horasAppsProd"]) ?>" required>
        <label class="etiqueta">Horas que pasas en apps no productivas</label>
        <input type="text" name="horasAppsNoProd" value="<?= e($encuestado["horasAppsNoProd"]) ?>" required>
        <button type="submit" class="boton">Guardar cambios</button>
    </form>

    <a class="boton" href="listar.php">Cancelar</a>
</body>
</html>