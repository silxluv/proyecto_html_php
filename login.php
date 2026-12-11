<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Inicio de sesión</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="contenido">
        <img src="imagenes/Pangolin.png" alt="" class="imagen_pangolin">
        <h3>Inicio de sesión</h3>
        <form action="validar.php" method="POST" class="formulario">
            <label class="etiqueta">Usuario</label>
            <input type="text" name="usuario" required>
            <br><br>
            <label class="etiqueta">Contraseña</label>
            <input type="password" name="contraseña" required>
            <br><br>
            <button class="boton" type="submit">Entrar</button>
        </form>
    </main>
</body>
</html>