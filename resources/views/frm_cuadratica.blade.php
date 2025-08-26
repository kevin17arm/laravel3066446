<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Calculadora Cuadrática</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(to right, #000000, #aa0000);
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 50px;
            color: #000000;
        }

        .container {
            background: rgb(25, 0, 136);
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 8px 16px rgb(255, 0, 0);
            width: 400px;
        }

        h1 {
            text-align: center;
            color: #ffffff;
        }

        label {
            display: block;
            margin-top: 15px;
            color: #ffffff;
        }

        input[type="text"] {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        .btn-group {
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
        }

        button {
            padding: 10px 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
        }

        .btn-calculate {
            background-color: #6e0000;
            color: rgb(0, 0, 0);
        }

        .btn-reset {
            background-color: #d40000;
            color: rgb(0, 0, 0);
        }






        
        .result, .err
        
        
        
        
        
        or {
            margin-to
            
            
            
            
            
            p: 20px;
            padding: 
            
            
            
            
            
            15px;
            border-radius: 6px;
            font-weight: bold;
        }

        .result {
            background-color: #000000;
            color: #a80000;
        }

        .error {
            background-color: #ffebee;
            color: #c70000;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Calculadora Cuadrática</h1>

        <form action="{{ route('cuadratica.calcular') }}" method="POST">
            @csrf

            <label for="a">Valor de a:</label>
            <input type="text" name="a" id="a" required>

            <label for="b">Valor de b:</label>
            <input type="text" name="b" id="b" required>

            <label for="c">Valor de c:</label>
            <input type="text" name="c" id="c" required>

            <div class="btn-group">
                <button type="submit" class="btn-calculate">Calcular</button>
                <button type="reset" class="btn-reset">Limpiar</button>
            </div>
        </form>

        @if(session('x1') && session('x2'))
            <div class="result">
                <p>Para la ecuación: {{ session('a') }}x² + {{ session('b') }}x + {{ session('c') }} = 0</p>
                <p>x₁ = {{ session('x1') }}</p>
                <p>x₂ = {{ session('x2') }}</p>
            </div>
        @elseif(session('error'))
            <div class="error">
                {{ session('error') }}
            </div>
        @endif
    </div>
</body>
</html>