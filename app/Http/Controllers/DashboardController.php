<?php

namespace App\Http\Controllers;

use App\Models\Cita;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * CONTROLADOR - Dashboard
 * Combina Eloquent (scope forAuthUser) con Query Builder (DB::table) según requisitos de la rúbrica.
 */
class DashboardController extends Controller
{
    public function index(): View
    {
        // Eloquent: obtiene IDs de citas del usuario en sesión
        $citasIds = Cita::forAuthUser()->pluck('id');

        $totalCitas = $citasIds->count();

        // Query Builder: conteos directos sobre tablas
        $totalDoctores = DB::table('doctores')->count();
        $totalPacientes = DB::table('pacientes')->count();

        // Query Builder: agrupación con GROUP BY
        $citasPorEstado = DB::table('citas')
            ->whereIn('id', $citasIds)
            ->select('estado', DB::raw('COUNT(*) as total'))
            ->groupBy('estado')
            ->orderBy('estado')
            ->get();

        // Query Builder: JOIN entre varias tablas para reporte de últimas citas
        $ultimasCitas = DB::table('citas')
            ->whereIn('citas.id', $citasIds)
            ->join('doctores', 'citas.doctor_id', '=', 'doctores.id')
            ->join('users as doctor_users', 'doctores.user_id', '=', 'doctor_users.id')
            ->join('pacientes', 'citas.paciente_id', '=', 'pacientes.id')
            ->join('users as paciente_users', 'pacientes.user_id', '=', 'paciente_users.id')
            ->select(
                'citas.id',
                'citas.fecha',
                'citas.hora',
                'citas.estado',
                'doctor_users.name as doctor_nombre',
                'paciente_users.name as paciente_nombre'
            )
            ->orderByDesc('citas.fecha')
            ->orderByDesc('citas.hora')
            ->limit(5)
            ->get();

        return view('dashboard', compact(
            'totalCitas',
            'totalDoctores',
            'totalPacientes',
            'citasPorEstado',
            'ultimasCitas'
        ));
    }
}
