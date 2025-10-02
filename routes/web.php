<?php

use lib\Route;
use app\controllers\Controller;
use app\controllers\SolicitudController;


Route::get("/", [app\controllers\SolicitudController::class, 'mostrarFormulario']);
Route::post("/", [app\controllers\SolicitudController::class, 'procesarSolicitud']);


Route::dispatch();
?>
