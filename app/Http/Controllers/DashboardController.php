<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        return match($user->role) {
            'paciente' => view('dashboards.paciente'),
            'enfermera' => view('dashboards.enfermera'),
            'doctor' => view('dashboards.doctor'),
            'admin' => view('dashboards.admin'),
            default => abort(403),
        };
    }
}
