<?php

namespace App\Http\Controllers;

use App\Models\Cita;
use App\Models\Doctor;
use App\Models\Paciente;

class DashboardController extends Controller
{
    public function index()
    {
        $totalCitas = Cita::count();

        $totalDoctores = Doctor::count();

        $totalPacientes = Paciente::count();

        return view('dashboard', compact(
            'totalCitas',
            'totalDoctores',
            'totalPacientes'
        ));
    }
}