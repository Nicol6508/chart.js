<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    public function showChart()
    {
        // Datos de usuarios registrados por mes (simulados para el ejemplo)
        $userData = [
            'labels' => ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
            'data' => [65, 59, 80, 81, 56, 55, 40, 45, 60, 70, 75, 90]
        ];

        return view('users-chart', compact('userData'));
    }
}