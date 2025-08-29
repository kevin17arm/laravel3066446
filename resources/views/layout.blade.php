<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Ejercicios Laravel</title>
<style>
/* 👻 Estilo general del body */
body {
    font-family: "Courier New", monospace; /* Tipografía más cripi */
    background-color: #050505; /* Negro absoluto */
    color: #e6e6e6; /* Gris claro para contraste */
    margin: 0;
    padding: 0;
    text-shadow: 0 0 5px rgba(255, 0, 0, 0.3); /* Sombras sangrientas */
}

/* 👻 Encabezado principal */
header {
    background: linear-gradient(90deg, #4d0000, #2d003d); 
    /* Rojo sangre oscuro → morado sombrío */
    padding: 20px;
    text-align: center;
    font-size: 28px;
    font-weight: bold;
    color: #ff1a1a; /* Rojo brillante para contraste */
    text-shadow: 0 0 10px #ff0000, 0 0 20px #800080; /* Glow cripi */
    letter-spacing: 2px;
}

/* 👻 Contenedor central */
.container {
    width: 80%;
    margin: 20px auto;
    background: #0d0d0d; /* Negro más profundo */
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0px 0px 25px rgba(128, 0, 128, 0.4), 0px 0px 40px rgba(179, 0, 0, 0.5); 
    /* Sombras moradas y rojas */
}

/* 👻 Estilo de enlaces (botones de navegación) */
a {
    color: #fff;
    text-decoration: none;
    background: linear-gradient(90deg, #660000, #330033); 
    /* Rojo vino → púrpura oscuro */
    padding: 12px 18px;
    margin: 8px;
    display: inline-block;
    border-radius: 8px;
    transition: 0.3s;
    box-shadow: 0 0 12px rgba(179, 0, 0, 0.6);
}
a:hover {
    background: linear-gradient(90deg, #330033, #660000); 
    transform: scale(1.08) rotate(-1deg);
    box-shadow: 0 0 20px rgba(255, 0, 0, 0.8), 0 0 25px rgba(128, 0, 128, 0.6);
}

/* 👻 Inputs y botones */
input, button {
    padding: 12px;
    margin: 6px;
    border: none;
    border-radius: 8px;
    background: #1a1a1a;
    color: #e6e6e6;
    font-family: "Courier New", monospace;
    box-shadow: inset 0 0 8px rgba(179, 0, 0, 0.6);
}
button {
    background: linear-gradient(90deg, #660000, #330033);
    cursor: pointer;
    transition: 0.3s;
}
button:hover {
    background: linear-gradient(90deg, #330033, #660000);
    transform: scale(1.1);
    box-shadow: 0 0 20px rgba(255, 0, 0, 0.8), 0 0 25px rgba(128, 0, 128, 0.8);
}
</style>
</head>
<body>
<header>Ejercicios en Laravel</header>
<div class="container">
    @yield('content')
</div>
</body>
</html>
