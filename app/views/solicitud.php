<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Solicirud de credito</title>
</head>
<body>
    <h1>Simulador de Crédito</h1>
    <form action="/index.php" method="post">
        <label for="nombre">Nombre completo:</label><br>
        <input type="text" id="nombre" name="nombre" required><br><br>

        <label for="correo">Correo electronico:</label><br>
        <input type="email" id="correo" name="correo" required><br><br>

        <label for="dui">Numero de DUI:</label><br>
        <input type="text" id="dui" name="dui" placeholder="00000000-0" required><br><br>

        <label for="monto">Monto del prstamo ($):</label><br>
        <input type="number" id="monto" name="monto" min="1" step="0.01" required><br><br>

        <label for="tasa">Tasa de interes anual (%):</label><br>
        <input type="number" id="tasa" name="tasa" min="0.01" step="0.01" required><br><br>

        <label for="plazo">Plazo (meses):</label><br>
        <input type="number" id="plazo" name="plazo" min="1" required><br><br>

        <input type="submit" value="simular Crédito">
    </form>
</body>
</html>