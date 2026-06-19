@extends('layouts.soft-ui')

@section('title', 'Edit Location')
@section('page-title', 'Edit Location')

@section('content')
    <div class="row mb-4">
        <div class="col-lg-12 d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-0">Edit Location</h5>
                <p class="text-sm text-muted mb-0">Update the parking location details.</p>
            </div>
            <a href="{{ route('locations.index') }}" class="btn btn-outline-secondary">Back to Locations</a>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body p-4">
                    <form action="{{ route('locations.update', $location) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label class="form-label">Location Name</label>
                            <input type="text" name="location_name" value="{{ old('location_name', $location->location_name) }}" class="form-control @error('location_name') is-invalid @enderror" placeholder="Enter location name">
                            @error('location_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Motorcycle Slots</label>
                                <input type="number" name="max_motorcycle" value="{{ old('max_motorcycle', $location->max_motorcycle) }}" class="form-control @error('max_motorcycle') is-invalid @enderror" min="0" placeholder="0">
                                @error('max_motorcycle')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Car Slots</label>
                                <input type="number" name="max_car" value="{{ old('max_car', $location->max_car) }}" class="form-control @error('max_car') is-invalid @enderror" min="0" placeholder="0">
                                @error('max_car')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Other Slots</label>
                                <input type="number" name="max_other" value="{{ old('max_other', $location->max_other) }}" class="form-control @error('max_other') is-invalid @enderror" min="0" placeholder="0">
                                @error('max_other')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <button type="submit" class="btn bg-gradient-primary">Update Location</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
