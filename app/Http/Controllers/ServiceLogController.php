<?php

namespace App\Http\Controllers;

use App\Models\ServiceLog;
use App\Models\ServiceType;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ServiceLogController extends Controller
{
    public function create(Vehicle $vehicle)
    {
        $this->authorizeOwner($vehicle);
        $serviceTypes = ServiceType::orderBy('name')->get();

        return view('service_logs.create', compact('vehicle', 'serviceTypes'));
    }

    public function store(Request $request, Vehicle $vehicle)
    {
        $this->authorizeOwner($vehicle);

        $validated = $request->validate([
            'service_type_id' => ['required', 'exists:service_types,id'],
            'service_date' => ['required', 'date', 'before_or_equal:today'],
            'km_at_service' => ['required', 'integer', 'min:0'],
            'cost' => ['nullable', 'numeric', 'min:0'],
            'workshop_name' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string'],
        ]);

        $vehicle->serviceLogs()->create($validated);

        // Perbarui km kendaraan jika km servis lebih besar dari km tercatat saat ini
        if ($validated['km_at_service'] > $vehicle->current_km) {
            $vehicle->update(['current_km' => $validated['km_at_service']]);
        }

        return redirect()->route('vehicles.show', $vehicle)->with('success', 'Riwayat servis berhasil dicatat.');
    }

    public function edit(Vehicle $vehicle, ServiceLog $serviceLog)
    {
        $this->authorizeOwner($vehicle);
        $serviceTypes = ServiceType::orderBy('name')->get();

        return view('service_logs.edit', compact('vehicle', 'serviceLog', 'serviceTypes'));
    }

    public function update(Request $request, Vehicle $vehicle, ServiceLog $serviceLog)
    {
        $this->authorizeOwner($vehicle);

        $validated = $request->validate([
            'service_type_id' => ['required', 'exists:service_types,id'],
            'service_date' => ['required', 'date', 'before_or_equal:today'],
            'km_at_service' => ['required', 'integer', 'min:0'],
            'cost' => ['nullable', 'numeric', 'min:0'],
            'workshop_name' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string'],
        ]);

        $serviceLog->update($validated);

        return redirect()->route('vehicles.show', $vehicle)->with('success', 'Riwayat servis berhasil diperbarui.');
    }

    public function destroy(Vehicle $vehicle, ServiceLog $serviceLog)
    {
        $this->authorizeOwner($vehicle);
        $serviceLog->delete();

        return redirect()->route('vehicles.show', $vehicle)->with('success', 'Riwayat servis berhasil dihapus.');
    }

    private function authorizeOwner(Vehicle $vehicle): void
    {
        if ($vehicle->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses ke kendaraan ini.');
        }
    }
}
