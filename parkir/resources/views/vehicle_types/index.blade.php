@extends('layouts.soft-ui')

@section('title', 'Vehicle Type')
@section('page-title', 'Vehicle Type')

@section('content')
    <div class="row mb-4">
        <div class="col-lg-12 d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-0">Vehicle Type Data Table</h5>
                <p class="text-sm text-muted mb-0">Manage parking rate categories.</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('vehicle-types.create') }}" class="btn bg-gradient-fuchsia">+ Add New Vehicle Type</a>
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
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Vehicle Type</th>
                                    <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">First Hour Charges</th>
                                    <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Next Hour Charges</th>
                                    <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Max Cost Per Day</th>
                                    <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($vehicleTypes as $type)
                                    <tr>
                                        <td>
                                            <p class="text-xs font-weight-bold mb-0">{{ $loop->iteration }}</p>
                                        </td>
                                        <td>
                                            <p class="text-xs font-weight-bold mb-0 text-capitalize">{{ str_replace('_', ' ', $type->jenis) }}</p>
                                        </td>
                                        <td class="text-center">
                                            <p class="text-xs font-weight-bold mb-0">Rp {{ number_format($type->perjam_pertama, 0, ',', '.') }}</p>
                                        </td>
                                        <td class="text-center">
                                            <p class="text-xs font-weight-bold mb-0">Rp {{ number_format($type->perjam_berikutnya, 0, ',', '.') }}</p>
                                        </td>
                                        <td class="text-center">
                                            <p class="text-xs font-weight-bold mb-0">Rp {{ number_format($type->max_perhari, 0, ',', '.') }}</p>
                                        </td>
                                        <td class="text-center">
                                            <a href="{{ route('vehicle-types.edit', $type) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                            <form action="{{ route('vehicle-types.destroy', $type) }}" method="POST" class="d-inline-block" onsubmit="return confirm('Delete this vehicle type?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-4">
                                            <p class="text-xs text-secondary mb-0">No vehicle types available yet.</p>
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
