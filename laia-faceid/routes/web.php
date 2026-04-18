<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// 1. Ruta para mostrar la cámara
Route::get('/verificacion', function () {
    return view('verificacion');
});

// 2. Ruta para procesar la comparación facial
Route::post('/verificar-facial', function (Request $request) {

    // Ruta de tu foto de referencia en el Mac
    $pathReferencia = storage_path('app/public/yo.jpg');

    // Comprobación: ¿Existe la foto de referencia?
    if (!file_exists($pathReferencia)) {
        return response()->json([
            'verified' => false,
            'error' => "No se encuentra la foto de referencia en: $pathReferencia. Asegúrate de haber subido 'yo.jpg' a storage/app/public/"
        ], 404);
    }

    // Comprobación: ¿Ha llegado la foto de la webcam?
    if (!$request->hasFile('foto_webcam')) {
        return response()->json([
            'verified' => false,
            'error' => 'No se ha recibido la imagen de la webcam'
        ], 400);
    }

    $fotoWebcam = $request->file('foto_webcam');

    try {
        // Enviamos la petición al contenedor Docker (Puerto 8181)
        // Usamos 127.0.0.1 porque Docker está mapeado al localhost de tu Mac
        $response = Http::timeout(60)->attach(
            'img1', file_get_contents($pathReferencia), 'referencia.jpg'
        )->attach(
            'img2', file_get_contents($fotoWebcam->getRealPath()), 'webcam.jpg'
        )->post('http://127.0.0.1:8181/verify');

        if ($response->successful()) {
            return $response->json();
        }

        return response()->json([
            'verified' => false,
            'error' => 'La IA respondió con un error',
            'details' => $response->body()
        ], 500);

    } catch (\Exception $e) {
        // Si entra aquí es porque Laravel no puede conectar con el Docker
        return response()->json([
            'verified' => false,
            'error' => 'No se pudo conectar con el microservicio de IA (Docker)',
            'details' => $e->getMessage()
        ], 500);
    }
});
