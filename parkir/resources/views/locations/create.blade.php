@extends('layouts.soft-ui')

@section('title', 'Add Location')
@section('page-title', 'Add Location')

@section('content')
    <div class="row mb-4">
        <div class="col-lg-12 d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-0">Add New Location</h5>
                <p class="text-sm text-muted mb-0">Create a new parking location for your system.</p>
            </div>
            <a href="{{ route('locations.index') }}" class="btn btn-outline-secondary">Back to Location</a>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-8 col-lg-10 col-12">
            <div class="card">
                <div class="card-body px-4 pt-4 pb-2">
                    <form method="POST" action="{{ route('locations.store') }}">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Location Name</label>
                            <input type="text" name="location_name" value="{{ old('location_name') }}" class="form-control @error('location_name') is-invalid @enderror" placeholder="Enter location name">
                            @error('location_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Max Motorcycle</label>
                                <input type="number" name="max_motorcycle" value="{{ old('max_motorcycle', 0) }}" class="form-control @error('max_motorcycle') is-invalid @enderror" min="0">
                                @error('max_motorcycle')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Max Car</label>
                                <input type="number" name="max_car" value="{{ old('max_car', 0) }}" class="form-control @error('max_car') is-invalid @enderror" min="0">
                                @error('max_car')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Max Truck/Bus/Other</label>
                                <input type="number" name="max_other" value="{{ old('max_other', 0) }}" class="form-control @error('max_other') is-invalid @enderror" min="0">
                                @error('max_other')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <button type="submit" class="btn bg-gradient-primary">Save Location</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
