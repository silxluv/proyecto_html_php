<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Panel de admin</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main>
        <h3>Interfaz para el admin (yo merengues)</h3>
    </main>
    <nav class="navegacion" aria-label="Navegacion principal">
        <ul>
            <li class="lista"><a href="listar.php">
                Ver reportes de horas en el celular por grupo de edades
                <span class="icono"><ion-icon name="home-outline"></ion-icon></span>
            </a></li>
            <li class="lista"><a href="index.php">
                Ir a la encuesta
                <span class="icono"><ion-icon name="survey-outline"></ion-icon></span>
            </a></li>
            <li class="lista"><a href="eliminar.php">
                Eliminar una respuesta
                <span class="icono"><ion-icon name="trash-outline"></ion-icon></span>
            </a></li>
            <li class="lista"><a href="modificar.php">
                Modificar
                <span class="icono"><ion-icon name="create-outline"></ion-icon></span>
            </a></li>
        </ul>
    </nav>

    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
</body>
</html>