<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class PokemonController extends Controller
{
    public function showChart()
    {
        return view('pokemon-chart');
    }

    public function getPokemonData()
    {
        try {
            // Consumir API de Pokémon
            $response = Http::get('https://pokeapi.co/api/v2/type');
            
            if ($response->successful()) {
                $types = $response->json()['results'];
                
                // Obtener cantidad de Pokémon por tipo
                $typeData = [];
                $typeLabels = [];
                
                foreach ($types as $type) {
                    $typeResponse = Http::get($type['url']);
                    if ($typeResponse->successful()) {
                        $typeDetails = $typeResponse->json();
                        $typeLabels[] = ucfirst($type['name']);
                        $typeData[] = count($typeDetails['pokemon']);
                    }
                    
                    // Limitar a 10 tipos para no sobrecargar el gráfico
                    if (count($typeLabels) >= 10) {
                        break;
                    }
                }
                
                return response()->json([
                    'labels' => $typeLabels,
                    'data' => $typeData,
                    'success' => true
                ]);
            }
            
            return response()->json([
                'success' => false,
                'error' => 'No se pudo obtener datos de la API'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ]);
        }
    }
}