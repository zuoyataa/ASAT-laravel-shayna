@extends('layouts.soft-ui')

@section('title', 'Location Report')
@section('page-title', 'Location Report')

@section('content')
    <div class="row mb-4">
        <div class="col-lg-12 d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-0">Location Report</h5>
                <p class="text-sm text-muted mb-0">Review all parking locations and current capacity.</p>
            </div>
            <a href="{{ route('locations.index') }}" class="btn btn-outline-secondary">Back to List</a>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body p-3">
                    <div class="row mb-4">
                        <div class="col-lg-4 col-md-6 mb-3">
                            <div class="card bg-gradient-success text-white p-3">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <div>
                                        <p class="text-sm opacity-8 mb-1">Total Locations</p>
                                        <h4 class="mb-0">{{ $locations->count() }}</h4>
                                    </div>
                                    <i class="ni ni-world text-white fs-3"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table align-items-center mb-0">
                            <thead>
                                <tr>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Location</th>
                                    <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Motorcycle</th>
                                    <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Car</th>
                                    <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Other</th>
                                    <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Available Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($locations as $location)
                                    <tr>
                                        <td>
                                            <p class="text-xs font-weight-bold mb-0">{{ $location->location_name }}</p>
                                        </td>
                                        <td class="text-center">
                                            <p class="text-xs mb-0">{{ $location->available_motorcycle }} / {{ $location->max_motorcycle }}</p>
                                        </td>
                                        <td class="text-center">
                                            <p class="text-xs mb-0">{{ $location->available_car }} / {{ $location->max_car }}</p>
                                        </td>
                                        <td class="text-center">
                                            <p class="text-xs mb-0">{{ $location->available_other }} / {{ $location->max_other }}</p>
                                        </td>
                                        <td class="text-center">
                                            <p class="text-xs mb-0">{{ $location->available_motorcycle + $location->available_car + $location->available_other }}</p>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
