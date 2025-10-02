<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Resultado</title>
    <style>
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: center; }
        th { background: #f0f0f0; }
    </style>
</head>
<body>
    <h1>Resultado de la Simulacin</h1>
    <h2>Datos Cliente</h2>
    <ul>
        <li><strong>Nombre:</strong> <?= htmlspecialchars($nombre) ?></li>
        <li><strong>Correo:</strong> <?= htmlspecialchars($correo) ?></li>
        <li><strong>DUI:</strong> <?= htmlspecialchars($dui) ?></li>
        <li><strong>monto solicitado:</strong> $<?= number_format($monto,2) ?></li>
        <li><strong>Tasa de interes anual:</strong> <?= number_format($tasa,2) ?>%</li>
        <li><strong>Plazo:</strong> <?= $plazo ?> meses</li>
        <li><strong>Cuota mensual:</strong> $<?= number_format($cuota,2) ?></li>
    </ul>
    <h2>Tabla de amortizacin</h2>
    <table>
        <thead>
            <tr>
                <th>Mes</th>
                <th>Cuota</th>
                <th>Interés</th>
                <th>Capital</th>
                <th>saldo Pendiente</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($tabla as $fila): ?>
            <tr>
                <td><?= $fila['mes'] ?></td>
                <td>$<?= number_format($fila['cuota'],2) ?></td>
                <td>$<?= number_format($fila['interes'],2) ?></td>
                <td>$<?= number_format($fila['capital'],2) ?></td>
                <td>$<?= number_format($fila['saldo_pendiente'],2) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <br>
</body>
</html>
