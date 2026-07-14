@if ($errors->any())
    <div class="alert alert-danger">
        @foreach ($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif

<div class="row g-3">
    <div class="col-md-12">
        <label class="form-label">Nama Jenis Servis</label>
        <input type="text" name="name" class="form-control" value="{{ old('name', $serviceType->name ?? '') }}" placeholder="mis. Ganti Oli Mesin" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Interval (KM)</label>
        <input type="number" name="interval_km" class="form-control" value="{{ old('interval_km', $serviceType->interval_km ?? '') }}" min="0" placeholder="mis. 3000">
    </div>
    <div class="col-md-6">
        <label class="form-label">Interval (Bulan)</label>
        <input type="number" name="interval_months" class="form-control" value="{{ old('interval_months', $serviceType->interval_months ?? '') }}" min="0" placeholder="mis. 3">
    </div>
    <div class="col-md-12">
        <label class="form-label">Deskripsi</label>
        <textarea name="description" class="form-control" rows="3">{{ old('description', $serviceType->description ?? '') }}</textarea>
    </div>
</div>

<div class="mt-4">
    <button type="submit" class="btn btn-dark">Simpan</button>
    <a href="{{ route('service-types.index') }}" class="btn btn-outline-secondary">Batal</a>
</div>
