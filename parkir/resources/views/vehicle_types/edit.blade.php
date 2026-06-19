@extends('layouts.soft-ui')

@section('title', 'Edit Vehicle Type')
@section('page-title', 'Edit Vehicle Type')

@section('content')
    <div class="row mb-4">
        <div class="col-lg-12 d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-0">Edit Vehicle Type</h5>
                <p class="text-sm text-muted mb-0">Update the parking rate configuration.</p>
            </div>
            <a href="{{ route('vehicle-types.index') }}" class="btn btn-outline-secondary">Back to List</a>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body p-4">
                    <form action="{{ route('vehicle-types.update', $vehicleType) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label class="form-label">Vehicle Type</label>
                            <select name="jenis" class="form-control @error('jenis') is-invalid @enderror">
                                <option value="">Select vehicle type</option>
                                <option value="motorcycle" {{ old('jenis', $vehicleType->jenis) == 'motorcycle' ? 'selected' : '' }}>Motorcycle</option>
                                <option value="car" {{ old('jenis', $vehicleType->jenis) == 'car' ? 'selected' : '' }}>Car</option>
                                <option value="other" {{ old('jenis', $vehicleType->jenis) == 'other' ? 'selected' : '' }}>Other</option>
                            </select>
                            @error('jenis')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">First Hour Charges</label>
                            <input type="number" name="perjam_pertama" value="{{ old('perjam_pertama', $vehicleType->perjam_pertama) }}" class="form-control @error('perjam_pertama') is-invalid @enderror" min="0">
                            @error('perjam_pertama')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Next Hour Charges</label>
                            <input type="number" name="perjam_berikutnya" value="{{ old('perjam_berikutnya', $vehicleType->perjam_berikutnya) }}" class="form-control @error('perjam_berikutnya') is-invalid @enderror" min="0">
                            @error('perjam_berikutnya')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Max Cost Per Day</label>
                            <input type="number" name="max_perhari" value="{{ old('max_perhari', $vehicleType->max_perhari) }}" class="form-control @error('max_perhari') is-invalid @enderror" min="0">
                            @error('max_perhari')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <button type="submit" class="btn bg-gradient-primary">Update Vehicle Type</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
