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
     * Novedad Actividad 27: Método central para inyectar el Token (api_token)
     * en TODAS las peticiones automáticamente.
     */
    protected function getClient()
    {
        $client = Http::timeout(5);
        
        // Buscamos la llave con el nombre exacto que exige tu página: api_token
        if (session()->has('api_token')) {
            $client->withToken(session('api_token'));
        }

        return $client;
    }

    public function get($endpoint)
    {
        try {
            $response = $this->getClient()->get("{$this->baseUrl}/{$endpoint}");
            
            if ($response->successful()) {
                return $this->cleanResponse($response) ?? [];
            }
            
            return []; 
        } catch (\Exception $e) {
            Log::error("Error en ProxyService GET [{$endpoint}]: " . $e->getMessage());
            return [];
        }
    }

    public function post($endpoint, $data, $file = null, $fileField = 'foto')
    {
        try {
            $client = $this->getClient();

            if ($file) {
                $response = $client->attach(
                    $fileField,
                    file_get_contents($file->getRealPath()),
                    $file->getClientOriginalName()
                )->post("{$this->baseUrl}/{$endpoint}", $data);
            } else {
                $response = $client->post("{$this->baseUrl}/{$endpoint}", $data);
            }

            return $this->cleanResponse($response);
        } catch (\Exception $e) {
            Log::error("Error en ProxyService POST [{$endpoint}]: " . $e->getMessage());
            return null;
        }
    }

    public function update($endpoint, $id, $data, $file = null, $fileField = 'foto')
    {
        try {
            // TRUCO DE LARAVEL: Forzamos un POST pero actúa como PUT.
            if ($file) {
                $data['_method'] = 'PUT';
                return $this->post("{$endpoint}/{$id}", $data, $file, $fileField);
            }

            $response = $this->getClient()->put("{$this->baseUrl}/{$endpoint}/{$id}", $data);
            return $this->cleanResponse($response);
        } catch (\Exception $e) {
            Log::error("Error en ProxyService PUT [{$endpoint}]: " . $e->getMessage());
            return null;
        }
    }

    public function delete($endpoint, $id)
    {
        try {
            $response = $this->getClient()->delete("{$this->baseUrl}/{$endpoint}/{$id}");
            return $this->cleanResponse($response);
        } catch (\Exception $e) {
            Log::error("Error en ProxyService DELETE [{$endpoint}]: " . $e->getMessage());
            return null;
        }
    }

    private function cleanResponse($response)
    {
        $texto = $response->body();
        
        $inicio = strpos($texto, '{');
        $inicioArreglo = strpos($texto, '[');

        $posicionReal = false;
        if ($inicio !== false && $inicioArreglo !== false) {
            $posicionReal = min($inicio, $inicioArreglo);
        } elseif ($inicio !== false) {
            $posicionReal = $inicio;
        } elseif ($inicioArreglo !== false) {
            $posicionReal = $inicioArreglo;
        }

        if ($posicionReal !== false) {
            $jsonLimpio = substr($texto, $posicionReal);
            return json_decode($jsonLimpio, true);
        }

        return $response->json();
    }
}