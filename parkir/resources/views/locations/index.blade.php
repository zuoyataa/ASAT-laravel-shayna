@extends('layouts.soft-ui')

@section('title', 'Location')
@section('page-title', 'Location')

@section('content')
    <div class="row mb-4">
        <div class="col-lg-12 d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-0">Location Data Table</h5>
                <p class="text-sm text-muted mb-0">Manage all parking locations here.</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('locations.report') }}" class="btn btn-outline-info">Location Report</a>
                <a href="{{ route('locations.create') }}" class="btn bg-gradient-fuchsia">+ Add New Location</a>
            </div>
        </div>
    </div>

    @if(session('success'))
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                Swal.fire({
                    icon: 'success',
                    title: 'Good Job',
                    text: '{{ session('success') }}',
                    confirmButtonText: 'OK',
                    customClass: {
                        confirmButton: 'btn bg-gradient-fuchsia'
                    },
                    buttonsStyling: false
                });
            });
        </script>
    @endif

    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-body px-0 pt-0 pb-2">
                    <div class="table-responsive p-3">
                        <table class="table align-items-center mb-0">
                            <thead>
                                <tr>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">No.</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Location Name</th>
                                    <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Motorcycle</th>
                                    <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Car</th>
                                    <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Other</th>
                                    <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($locations as $location)
                                    <tr>
                                        <td>
                                            <p class="text-xs font-weight-bold mb-0">{{ $loop->iteration }}</p>
                                        </td>
                                        <td>
                                            <p class="text-xs font-weight-bold mb-0">{{ $location->location_name }}</p>
                                        </td>
                                        <td class="text-center">
                                            <p class="text-xs font-weight-bold mb-0">{{ $location->available_motorcycle }} / {{ $location->max_motorcycle }}</p>
                                        </td>
                                        <td class="text-center">
                                            <p class="text-xs font-weight-bold mb-0">{{ $location->available_car }} / {{ $location->max_car }}</p>
                                        </td>
                                        <td class="text-center">
                                            <p class="text-xs font-weight-bold mb-0">{{ $location->available_other }} / {{ $location->max_other }}</p>
                                        </td>
                                        <td class="text-center">
                                            <a href="{{ route('locations.edit', $location) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                            <form action="{{ route('locations.destroy', $location) }}" method="POST" class="d-inline-block" onsubmit="return confirm('Delete this location?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-4">
                                            <p class="text-xs text-secondary mb-0">No locations available yet.</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

