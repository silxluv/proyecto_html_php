<?php
    require_once "conexion.php";
    
    $sql="SELECT id, edad, sexo, escolaridad, horasGral, horasAppsProd, horasAppsNoProd
        FROM encuestados
        ORDER BY id DESC";

    $consulta=$conexion->query($sql);
    $encuestados=$consulta->fetchAll(PDO::FETCH_ASSOC);

    function e($valor) {
        return htmlspecialchars(
            (string)$valor,
            ENT_QUOTES,
            "UTF-8"
        );
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reporte de los encuestados</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="contenido">
        <h3>Reporte de horas en el celular por grupo de edades</h3>
    </div>
</body>
</html>