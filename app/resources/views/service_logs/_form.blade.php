@if ($errors->any())
    <div class="alert alert-danger">
        @foreach ($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif

<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Jenis Servis</label>
        <select name="service_type_id" class="form-select" required>
            <option value="">-- Pilih --</option>
            @foreach($serviceTypes as $type)
                <option value="{{ $type->id }}" {{ old('service_type_id', $serviceLog->service_type_id ?? '') == $type->id ? 'selected' : '' }}>
                    {{ $type->name }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label">Tanggal Servis</label>
        <input type="date" name="service_date" class="form-control" value="{{ old('service_date', isset($serviceLog) ? $serviceLog->service_date->format('Y-m-d') : now()->format('Y-m-d')) }}" max="{{ now()->format('Y-m-d') }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">KM Saat Servis</label>
        <input type="number" name="km_at_service" class="form-control" value="{{ old('km_at_service', $serviceLog->km_at_service ?? $vehicle->current_km) }}" min="0" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Biaya (Rp)</label>
        <input type="number" name="cost" class="form-control" value="{{ old('cost', $serviceLog->cost ?? '') }}" min="0" step="0.01">
    </div>
    <div class="col-md-6">
        <label class="form-label">Nama Bengkel</label>
        <input type="text" name="workshop_name" class="form-control" value="{{ old('workshop_name', $serviceLog->workshop_name ?? '') }}">
    </div>
    <div class="col-md-12">
        <label class="form-label">Catatan</label>
        <textarea name="notes" class="form-control" rows="2">{{ old('notes', $serviceLog->notes ?? '') }}</textarea>
    </div>
</div>

<div class="mt-4">
    <button type="submit" class="btn btn-dark">Simpan</button>
    <a href="{{ route('vehicles.show', $vehicle) }}" class="btn btn-outline-secondary">Batal</a>
</div>
