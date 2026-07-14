<?php

namespace App\Http\Controllers;

use App\Models\ServiceLog;
use App\Models\ServiceType;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function userDashboard()
    {
        $vehicles = Vehicle::where('user_id', Auth::id())->get();

        $vehicleData = $vehicles->map(function ($vehicle) {
            return [
                'vehicle' => $vehicle,
                'statuses' => $vehicle->serviceStatuses(),
                'overall' => $vehicle->overallStatus(),
            ];
        });

        $monthlyCost = ServiceLog::whereHas('vehicle', fn ($q) => $q->where('user_id', Auth::id()))
            ->selectRaw("DATE_FORMAT(service_date, '%Y-%m') as month, SUM(cost) as total")
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        return view('dashboard.user', compact('vehicleData', 'monthlyCost'));
    }

    public function adminDashboard()
    {
        $totalUsers = User::where('role', 'user')->count();
        $totalVehicles = Vehicle::count();
        $totalServiceTypes = ServiceType::count();
        $totalLogs = ServiceLog::count();

        $recentLogs = ServiceLog::with(['vehicle.user', 'serviceType'])
            ->orderByDesc('service_date')
            ->take(10)
            ->get();

        return view('dashboard.admin', compact('totalUsers', 'totalVehicles', 'totalServiceTypes', 'totalLogs', 'recentLogs'));
    }
}
