@extends('layouts.soft-ui')

@section('title', 'Add Vehicle Type')
@section('page-title', 'Vehicle Type')

@section('content')
    <div class="row mb-4">
        <div class="col-lg-12 d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-0">Vehicle Type Input Form</h5>
                <p class="text-sm text-muted mb-0">Add a new rate type for parking fees.</p>
            </div>
            <a href="{{ route('vehicle-types.index') }}" class="btn btn-outline-secondary">Back to Vehicle Type</a>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-8 col-lg-10 col-12">
            <div class="card">
                <div class="card-body px-4 pt-4 pb-2">
                    <form method="POST" action="{{ route('vehicle-types.store') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Vehicle Type</label>
                            <select name="jenis" class="form-control @error('jenis') is-invalid @enderror">
                                <option value="">Select vehicle type</option>
                                <option value="motorcycle" {{ old('jenis') == 'motorcycle' ? 'selected' : '' }}>Motorcycle</option>
                                <option value="car" {{ old('jenis') == 'car' ? 'selected' : '' }}>Car</option>
                                <option value="other" {{ old('jenis') == 'other' ? 'selected' : '' }}>Other</option>
                            </select>
                            @error('jenis')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">First Hour Charges</label>
                            <input type="number" name="perjam_pertama" value="{{ old('perjam_pertama') }}" class="form-control @error('perjam_pertama') is-invalid @enderror" min="0">
                            @error('perjam_pertama')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Next Hour Charges</label>
                            <input type="number" name="perjam_berikutnya" value="{{ old('perjam_berikutnya') }}" class="form-control @error('perjam_berikutnya') is-invalid @enderror" min="0">
                            @error('perjam_berikutnya')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Max Cost Per Day</label>
                            <input type="number" name="max_perhari" value="{{ old('max_perhari') }}" class="form-control @error('max_perhari') is-invalid @enderror" min="0">
                            @error('max_perhari')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <button type="submit" class="btn bg-gradient-primary">Save Vehicle Type</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
