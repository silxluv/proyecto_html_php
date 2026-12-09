<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Yo sé que no hay ningún archivo de html, pero con esto demuestro lo
    que aprendí en mis clases de html :D -->
    <img class="imagen_lya" src="imagenes/lya_en_el_celular" alt="">
    <h2>Encuesta sobre el uso de los celulares</h2>
    <p>Esta encuesta tiene como objetivo saber qué tanto tiempo usan los jóvenes sus celulares</p>
    <p>Por ende, se te va a preguntar cosas como tu edad, las horas que
    pasas en apps productivas, no productivas y en general.</p>

    <form action="listar.php" method="POST">
        <label class="etiqueta">Edad</label>
        <input type="text" required>
        <br><br>
        <label class="etiqueta">Sexo</label>
        <select name="sexo" required>
            <option value="">Seleccione</option>
            <option value="masculino">Masculino</option>
            <option value="femenino">Femenino</option>
        </select>
        <br><br>
        <label class="etiqueta">Escolaridad</label>
        <select name="escolaridad" required>
            <option value="">Seleccione</option>
            <option value="prim">Primaria</option>
            <option value="secu">Secundaria</option>
            <option value="bach">Bachillerato</option>
            <option value="uni">Universidad</option>
        </select>
        <br><br>
        <label class="etiqueta">¿Cuántas horas sueles pasar en el celular en general?</label>
        <input type="text" required>
        <br><br>
        <label class="etiqueta">¿Cuántas horas pasas en apps productivas?</label>
        <input type="text" required>
        <label class="etiqueta">¿Cuántas horas pasas en apps no productivas (redes como Instagram, Tiktok, etc.)?</label>
        <input type="text" required>
        <br><br>
        <button type="submit" class="boton">Terminar encuesta</button>
    </form>
</body>
</html>