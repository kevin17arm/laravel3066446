<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Ejercicios Laravel</title>
<style>
body {
    font-family: Arial, sans-serif;
    background-color: #111;
    color: #fff;
    margin: 0;
    padding: 0;
}
header {
    background-color: #b30000;
    padding: 15px;
    text-align: center;
    font-size: 24px;
    font-weight: bold;
}
.container {
    width: 80%;
    margin: 20px auto;
    background: #222;
    padding: 20px;
    border-radius: 8px;
}
a {
    color: #fff;
    text-decoration: none;
    background: #b30000;
    padding: 10px;
    margin: 5px;
    display: inline-block;
    border-radius: 4px;
}
input, button {
    padding: 8px;
    margin: 5px;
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
