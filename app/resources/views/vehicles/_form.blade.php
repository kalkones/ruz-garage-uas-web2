@if ($errors->any())
    <div class="alert alert-danger">
        @foreach ($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif

<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Nama Panggilan Kendaraan</label>
        <input type="text" name="nickname" class="form-control" value="{{ old('nickname', $vehicle->nickname ?? '') }}" placeholder="mis. Motor Harian" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Jenis Kendaraan</label>
        <select name="type" class="form-select" required>
            <option value="">-- Pilih --</option>
            <option value="motor" {{ old('type', $vehicle->type ?? '') == 'motor' ? 'selected' : '' }}>Motor</option>
            <option value="mobil" {{ old('type', $vehicle->type ?? '') == 'mobil' ? 'selected' : '' }}>Mobil</option>
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label">Merk</label>
        <input type="text" name="brand" class="form-control" value="{{ old('brand', $vehicle->brand ?? '') }}" placeholder="mis. Honda" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Model</label>
        <input type="text" name="model" class="form-control" value="{{ old('model', $vehicle->model ?? '') }}" placeholder="mis. Vario 125" required>
    </div>
    <div class="col-md-4">
        <label class="form-label">Tahun</label>
        <input type="number" name="year" class="form-control" value="{{ old('year', $vehicle->year ?? '') }}" min="1980" max="{{ date('Y') + 1 }}">
    </div>
    <div class="col-md-4">
        <label class="form-label">Nomor Plat</label>
        <input type="text" name="plate_number" class="form-control" value="{{ old('plate_number', $vehicle->plate_number ?? '') }}">
    </div>
    <div class="col-md-4">
        <label class="form-label">KM Saat Ini</label>
        <input type="number" name="current_km" class="form-control" value="{{ old('current_km', $vehicle->current_km ?? 0) }}" min="0" required>
    </div>
</div>

<div class="mt-4">
    <button type="submit" class="btn btn-dark">Simpan</button>
    <a href="{{ route('vehicles.index') }}" class="btn btn-outline-secondary">Batal</a>
</div>
