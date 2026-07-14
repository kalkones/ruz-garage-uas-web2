<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VehicleController extends Controller
{
    public function index()
    {
        $vehicles = Vehicle::where('user_id', Auth::id())->latest()->get();
        return view('vehicles.index', compact('vehicles'));
    }

    public function create()
    {
        return view('vehicles.create');
    }

    public function store(Request $request)
    {
        $validated = $this->validateVehicle($request);
        $validated['user_id'] = Auth::id();

        Vehicle::create($validated);

        return redirect()->route('vehicles.index')->with('success', 'Kendaraan berhasil ditambahkan.');
    }

    public function edit(Vehicle $vehicle)
    {
        $this->authorizeOwner($vehicle);
        return view('vehicles.edit', compact('vehicle'));
    }

    public function update(Request $request, Vehicle $vehicle)
    {
        $this->authorizeOwner($vehicle);
        $validated = $this->validateVehicle($request);

        $vehicle->update($validated);

        return redirect()->route('vehicles.index')->with('success', 'Data kendaraan berhasil diperbarui.');
    }

    public function destroy(Vehicle $vehicle)
    {
        $this->authorizeOwner($vehicle);
        $vehicle->delete();

        return redirect()->route('vehicles.index')->with('success', 'Kendaraan berhasil dihapus.');
    }

    public function show(Vehicle $vehicle)
    {
        $this->authorizeOwner($vehicle);
        $statuses = $vehicle->serviceStatuses();
        $logs = $vehicle->serviceLogs()->with('serviceType')->get();

        return view('vehicles.show', compact('vehicle', 'statuses', 'logs'));
    }

    private function validateVehicle(Request $request): array
    {
        return $request->validate([
            'nickname' => ['required', 'string', 'max:100'],
            'type' => ['required', 'in:motor,mobil'],
            'brand' => ['required', 'string', 'max:50'],
            'model' => ['required', 'string', 'max:50'],
            'year' => ['nullable', 'integer', 'min:1980', 'max:' . (date('Y') + 1)],
            'plate_number' => ['nullable', 'string', 'max:20'],
            'current_km' => ['required', 'integer', 'min:0'],
        ]);
    }

    private function authorizeOwner(Vehicle $vehicle): void
    {
        if ($vehicle->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses ke kendaraan ini.');
        }
    }
}
