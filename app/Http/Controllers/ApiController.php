<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Exception;

class ApiController extends Controller
{
    public function index()
    {
        // 1. Obtener la IP del usuario
        $ip = request()->ip();
        
        // Si estás en local (127.0.0.1), usamos una IP fija de prueba (Guadalajara, MX)
        if ($ip == '127.0.0.1' || $ip == '::1') {
            $ip = '201.161.63.78'; 
        }

        // --- BLOQUE 1: GEOLOCALIZACIÓN (ip-api.com) ---
        try {
            // Ponemos un timeout de 3 segundos para evitar que la página se trabe
            $geoResponse = Http::timeout(3)->get("http://ip-api.com/json/" . $ip);
            $geoData = $geoResponse->successful() ? $geoResponse->json() : null;
        } catch (Exception $e) {
            $geoData = null; // Si falla la conexión, geoData es nulo
        }

        // Coordenadas por defecto por si falla la API de IP
        $lat = $geoData['lat'] ?? 20.66; 
        $lon = $geoData['lon'] ?? -103.39;

        // --- BLOQUE 2: CLIMA (open-meteo.com) ---
        try {
            $weatherResponse = Http::timeout(3)->get("https://api.open-meteo.com/v1/forecast", [
                'latitude' => $lat,
                'longitude' => $lon,
                'current_weather' => true,
                'timezone' => 'auto'
            ]);
            $weatherData = $weatherResponse->successful() ? $weatherResponse->json() : null;
        } catch (Exception $e) {
            $weatherData = null;
        }

        // --- BLOQUE 3: DIVISAS (frankfurter.app) ---
        try {
            $currencyResponse = Http::timeout(3)->get("https://api.frankfurter.app/latest", [
                'from' => 'USD',
                'to' => 'MXN'
            ]);
            $currencyData = $currencyResponse->successful() ? $currencyResponse->json() : null;
        } catch (Exception $e) {
            $currencyData = null;
        }

        // Retornamos la vista con los datos (o nulos si fallaron las APIs)
        return view('Proyecto.Bienvenida', compact('geoData', 'weatherData', 'currencyData'));
    }
}