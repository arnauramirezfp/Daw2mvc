<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        #container{
            display: flex;
            align-items: center;
            justify-content: space-around;
        }
        #logo{
            display: flex;
            align-items: center;
        }
    </style>
</head>
<body>
    <div id="container">
        <div id="logo">
            <img src="../assets/img/logo.webp" alt="logo" width="6%" height="6%">
            <img src="../assets/img/claudeats.svg" alt="texto del logo" width="20%">
        </div>
        <div id="menu">
            <a href="?controller=home" class="elemento-menu">Home</a>
            <a href="?controller=usuario" class="elemento-menu">Usuarios</a>
            <a href="?controller=producto" class="elemento-menu">Productos</a>
            <a href="?controller=categoria" class="elemento-menu">Categorias</a>
            <a href="?controller=categoria" class="iniciarsesion-menu">Iniciar Sesión</a>
            <a href="?controller=categoria" class="registrarse-menu">Registrarse</a>
        </div>
    </div>
</body>
</html>