<?php
namespace app\controllers;

class SolicitudController {
    public static function mostrarFormulario() {
        include __DIR__ . '/../views/solicitud.php';
    }

    public static function procesarSolicitud() {
        $errores = [];
        $nombre = $_POST['nombre'] ?? '';
        $correo = $_POST['correo'] ?? '';
        $dui = $_POST['dui'] ?? '';
        $monto = $_POST['monto'] ?? '';
        $tasa = $_POST['tasa'] ?? '';
        $plazo = $_POST['plazo'] ?? '';

        
        if (!preg_match('/^[A-Za-z]{3,}$/', $nombre)) {
            $errores[] = 'Nombre invalido.';
        }
        if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
            $errores[] = 'Correo electronico invlido';
        }
        if (!preg_match('/^[0-9]{8}-[0-9]$/', $dui)) {
            $errores[] = 'DUI invalido.  correcto: 00000000-0';
        }
        if (!is_numeric($monto) || $monto <= 0) {
            $errores[] = 'monto invalido';
        }
        if (!is_numeric($tasa) || $tasa <= 0) {
            $errores[] = 'tasa de interes invalida';
        }
        if (!is_numeric($plazo) || $plazo <= 0) {
            $errores[] = 'plazo invalido';
        }

        if ($errores) {
            include __DIR__ . '/../views/error.php';
            return;
        }

        
        $P = floatval($monto);
        $i = floatval($tasa) / 12 / 100;
        $n = intval($plazo);
        $cuota = $P * ($i * pow(1 + $i, $n)) / (pow(1 + $i, $n) - 1);

        $tabla = [];
        $saldo_pendiente = $P;
        for ($mes = 1; $mes <= $n; $mes++) {
            $interes = $saldo_pendiente * $i;
            $capital = $cuota - $interes;
            $saldo_pendiente -= $capital;
            if ($saldo_pendiente < 0) $saldo_pendiente = 0;
            $tabla[] = [
                'mes' => $mes,
                'cuota' => round($cuota, 2),
                'interes' => round($interes, 2),
                'capital' => round($capital, 2),
                'saldo_pendiente' => round($saldo_pendiente, 2)
            ];
        }

        include __DIR__ . '/../views/resultado.php';
    }
}
