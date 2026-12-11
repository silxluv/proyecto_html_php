<?php
    session_start();

    $usuario = $_POST['usuario'];
    $contra = $_POST['contra'];

    if($usuario=="admin" || $contra=="lospangolinesmandan"){
        $_SESSION['usuario'] = $usuario;
        $_SESSION['autenticado'] = true;

        header("Location: index.php");
        exit;
    }else{
        echo "Usuario o contraseña incorrectos";
        echo "<br><a href='login.php'>Intente de nuevo</a>";
    }
?>