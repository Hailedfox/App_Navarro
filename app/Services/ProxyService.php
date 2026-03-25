<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ProxyService
{
    protected $baseUrl;

 public function __construct()
    {
        // CAMBIAMOS 8080 por 8000 para pegarle a la API real
        $this->baseUrl = env('PROXY_URL', 'http://127.0.0.1:8000/api');
    }

    /**
     * Obtiene datos de la API. 
     * Retorna un array vacío si hay error para evitar fallos en la vista.
     */
    public function get($endpoint)
    {
        try {
            $response = Http::timeout(5)->get("{$this->baseUrl}/{$endpoint}");
            
            if ($response->successful()) {
                return $this->cleanResponse($response) ?? [];
            }
            
            return []; 
        } catch (\Exception $e) {
            Log::error("Error en ProxyService GET [{$endpoint}]: " . $e->getMessage());
            return [];
        }
    }

    public function post($endpoint, $data)
    {
        try {
            $response = Http::timeout(5)->post("{$this->baseUrl}/{$endpoint}", $data);
            return $this->cleanResponse($response);
        } catch (\Exception $e) {
            Log::error("Error en ProxyService POST [{$endpoint}]: " . $e->getMessage());
            return null;
        }
    }

    public function update($endpoint, $id, $data)
    {
        try {
            $response = Http::timeout(5)->put("{$this->baseUrl}/{$endpoint}/{$id}", $data);
            return $this->cleanResponse($response);
        } catch (\Exception $e) {
            Log::error("Error en ProxyService PUT [{$endpoint}]: " . $e->getMessage());
            return null;
        }
    }

    public function delete($endpoint, $id)
    {
        try {
            $response = Http::timeout(5)->delete("{$this->baseUrl}/{$endpoint}/{$id}");
            return $this->cleanResponse($response);
        } catch (\Exception $e) {
            Log::error("Error en ProxyService DELETE [{$endpoint}]: " . $e->getMessage());
            return null;
        }
    }

    /**
     * FUNCIÓN LIMPIADORA:
     * Elimina cualquier caracter basura (como un '}' colado) antes del JSON real.
     */
    private function cleanResponse($response)
    {
        $texto = $response->body();
        
        // Buscamos dónde empieza realmente el JSON
        $inicio = strpos($texto, '{');
        $inicioArreglo = strpos($texto, '[');

        // Determinamos qué empieza primero, si un objeto '{' o un arreglo '['
        $posicionReal = false;
        if ($inicio !== false && $inicioArreglo !== false) {
            $posicionReal = min($inicio, $inicioArreglo);
        } elseif ($inicio !== false) {
            $posicionReal = $inicio;
        } elseif ($inicioArreglo !== false) {
            $posicionReal = $inicioArreglo;
        }

        if ($posicionReal !== false) {
            // Recortamos desde la posición real en adelante
            $jsonLimpio = substr($texto, $posicionReal);
            return json_decode($jsonLimpio, true);
        }

        // Si no detecta nada raro, procesa normal
        return $response->json();
    }
}