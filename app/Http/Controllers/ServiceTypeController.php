<?php

namespace App\Http\Controllers;

use App\Models\ServiceType;
use Illuminate\Http\Request;

class ServiceTypeController extends Controller
{
    public function index()
    {
        $serviceTypes = ServiceType::latest()->get();
        return view('service_types.index', compact('serviceTypes'));
    }

    public function create()
    {
        return view('service_types.create');
    }

    public function store(Request $request)
    {
        $validated = $this->validateType($request);
        ServiceType::create($validated);

        return redirect()->route('service-types.index')->with('success', 'Jenis servis berhasil ditambahkan.');
    }

    public function edit(ServiceType $serviceType)
    {
        return view('service_types.edit', compact('serviceType'));
    }

    public function update(Request $request, ServiceType $serviceType)
    {
        $validated = $this->validateType($request);
        $serviceType->update($validated);

        return redirect()->route('service-types.index')->with('success', 'Jenis servis berhasil diperbarui.');
    }

    public function destroy(ServiceType $serviceType)
    {
        $serviceType->delete();
        return redirect()->route('service-types.index')->with('success', 'Jenis servis berhasil dihapus.');
    }

    private function validateType(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'interval_km' => ['nullable', 'integer', 'min:0'],
            'interval_months' => ['nullable', 'integer', 'min:0'],
            'description' => ['nullable', 'string'],
        ]);
    }
}
