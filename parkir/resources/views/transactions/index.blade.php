@extends('layouts.soft-ui')

@section('title', 'Transaction')
@section('page-title', 'Transaction')

@section('content')
    <div class="row mb-4 align-items-center">
        <div class="col-lg-6">
            <h5 class="mb-0">Transaction</h5>
            <p class="text-sm text-muted mb-0">Pick a vehicle type, choose a location, and enter the ticket.</p>
        </div>
        <div class="col-lg-6 text-lg-end mt-3 mt-lg-0">
            <div class="btn-group" role="group" aria-label="Vehicle type filters">
                @foreach($types as $type)
                    @php
                        $icon = $type->jenis === 'motorcycle' ? 'fas fa-motorcycle' : ($type->jenis === 'car' ? 'fas fa-car' : 'fas fa-truck');
                    @endphp
                    <a href="{{ route('transactions.index', ['jenis' => $type->jenis]) }}" class="btn btn-sm {{ optional($selectedType)->id === $type->id ? 'btn-dark' : 'btn-outline-secondary' }} text-uppercase">
                        <i class="{{ $icon }} me-2"></i> {{ strtoupper($type->jenis) }}
                    </a>
                @endforeach
                <a href="{{ route('transactions.index') }}" class="btn btn-sm {{ is_null($selectedType) ? 'btn-dark' : 'btn-outline-secondary' }} text-uppercase">
                    <i class="fas fa-th-large me-2"></i> ALL
                </a>
            </div>
            <a href="#transaction-form" class="btn bg-gradient-fuchsia btn-sm ms-2">
                <i class="fas fa-plus me-2"></i> ENTER VEHICLE
            </a>
            <button id="exitButton" type="button" class="btn btn-outline-dark btn-sm ms-2" disabled>
                <i class="fas fa-sign-out-alt me-2"></i> EXIT VEHICLE
            </button>
        </div>
    </div>

    @if(session('success'))
        <div class="modal fade" id="successModal" tabindex="-1" aria-labelledby="successModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content text-center">
                    <div class="modal-body py-5">
                        <div class="mb-4">
                            <div class="avatar avatar-lg bg-gradient-success rounded-circle mx-auto d-inline-flex align-items-center justify-content-center">
                                <i class="ni ni-check-bold text-white fs-3"></i>
                            </div>
                        </div>
                        <h5 class="mb-2">Good Job</h5>
                        <p class="text-muted">{{ session('success') }}</p>
                        @if(session('total_payment'))
                            <p class="text-lg font-weight-bold mt-2">Total Bayar: {{ session('total_payment') }}</p>
                        @endif
                        <button type="button" class="btn bg-gradient-fuchsia mt-3" data-bs-dismiss="modal">OK</button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <div class="row">
        <div class="col-lg-8 mb-4">
            <div class="row g-3">
                <div class="col-md-4">
                    <div class="card h-100 bg-gradient-dark text-white rounded-4">
                        <div class="card-body text-center py-5">
                            <p class="text-sm opacity-8 mb-1" id="transactionDay">{{ $serverTime->format('l') }}</p>
                            <h5 class="text-white mb-1" id="transactionDate">{{ $serverTime->format('d F Y') }}</h5>
                            <h2 class="mb-0" id="transactionTime">{{ $serverTime->format('H:i:s') }}</h2>
                            <p class="text-xs opacity-8 mt-3">Server time real-time (Jakarta)</p>
                        </div>
                    </div>
                </div>
                @forelse($locations as $location)
                    <div class="col-md-4">
                        <div class="card h-100 shadow-sm rounded-4 location-card">
                            <div class="card-body text-center py-4">
                                <div class="avatar avatar-xl bg-gradient-fuchsia mb-3 rounded-circle d-inline-flex align-items-center justify-content-center">
                                    <i class="ni ni-building text-white"></i>
                                </div>
                                <h6 class="text-dark mb-3">{{ $location->location_name }}</h6>
                                <div class="d-flex justify-content-center gap-2 mb-3">
                                    <span class="badge bg-gradient-success d-flex align-items-center gap-1"><i class="fas fa-motorcycle"></i>{{ $location->available_motorcycle }}<small>M</small></span>
                                    <span class="badge bg-gradient-primary d-flex align-items-center gap-1"><i class="fas fa-car"></i>{{ $location->available_car }}<small>C</small></span>
                                    <span class="badge bg-gradient-dark d-flex align-items-center gap-1"><i class="fas fa-truck"></i>{{ $location->available_other }}<small>O</small></span>
                                </div>
                                <p class="text-sm text-muted mb-0">Available capacity for each vehicle type</p>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="alert alert-secondary" role="alert">
                            No locations available. Please add locations first.
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
        <div class="col-lg-4 mb-4">
            <div class="card h-100 rounded-4">
                <div class="card-header pb-0 px-3 bg-transparent border-0">
                    <div class="d-flex justify-content-between align-items-center">
                        <h6 class="mb-0">Tickets</h6>
                        <a href="{{ route('transactions.history') }}" class="text-sm text-primary">VIEW ALL</a>
                    </div>
                </div>
                <div class="card-body p-3">
                    @forelse($transactions as $ticket)
                        <div class="ticket-card d-flex justify-content-between align-items-start mb-3 p-3 rounded-4 border border-2" data-id="{{ $ticket->id }}" data-no-tiket="{{ $ticket->no_tiket }}" data-no-polisi="{{ $ticket->no_polisi }}" data-location-id="{{ $ticket->id_lokasi }}" data-type-id="{{ $ticket->id_jenis }}" data-location="{{ $ticket->location->location_name }}" data-type="{{ ucfirst($ticket->type->jenis) }}">
                            <div>
                                <p class="text-xs text-uppercase text-secondary mb-1">{{ $ticket->masuk->format('d M Y') }}</p>
                                <h6 class="mb-1">{{ $ticket->no_tiket }}</h6>
                                <p class="text-xs text-muted mb-0">{{ $ticket->location->location_name }} / {{ ucfirst($ticket->type->jenis) }}</p>
                            </div>
                            <div class="text-end">
                                @if($ticket->keluar)
                                    <p class="text-sm text-success mb-1">Rp {{ number_format($ticket->total_bayar, 0, ',', '.') }}</p>
                                @endif
                                <a href="{{ route('transactions.ticket', $ticket) }}" target="_blank" class="btn btn-icon btn-sm btn-outline-dark" title="Download PDF">
                                    <i class="fas fa-file-pdf"></i>
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-4">
                            <p class="text-sm text-secondary mb-0">No tickets yet.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <form id="exit-form" method="POST" action="">
        @csrf
        <input type="hidden" name="no_polisi" id="exit_no_polisi">
    </form>

    <div class="row" id="transaction-form">
        <div class="col-lg-12">
            <div class="card transaction-input-card rounded-4 shadow-sm">
                <div class="card-body px-4 pt-4 pb-2">
                    <h6 class="mb-3">Transaction Input Form</h6>
                    <form method="POST" action="{{ route('transactions.store') }}" id="entry-form">
                        @csrf
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Ticket Number</label>
                                <input type="text" name="no_tiket" id="ticketNumber" value="{{ old('no_tiket', optional($selectedTicket)->no_tiket) }}" class="form-control @error('no_tiket') is-invalid @enderror" placeholder="Enter ticket number">
                                @error('no_tiket')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Police Number</label>
                                <input type="text" name="no_polisi" id="plateNumber" value="{{ old('no_polisi', optional($selectedTicket)->no_polisi) }}" class="form-control @error('no_polisi') is-invalid @enderror" placeholder="Enter plate number">
                                @error('no_polisi')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Location</label>
                                <select name="id_lokasi" id="locationSelect" class="form-control @error('id_lokasi') is-invalid @enderror">
                                    <option value="">Choose Location</option>
                                    @foreach($locations as $location)
                                        <option value="{{ $location->id }}" {{ old('id_lokasi', optional($selectedTicket)->id_lokasi) == $location->id ? 'selected' : '' }}>{{ $location->location_name }}</option>
                                    @endforeach
                                </select>
                                @error('id_lokasi')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="row align-items-end">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Vehicle Type</label>
                                <select name="id_jenis" id="typeSelect" class="form-control @error('id_jenis') is-invalid @enderror">
                                    <option value="">Choose Vehicle Type</option>
                                    @foreach($types as $type)
                                        <option value="{{ $type->id }}" {{ old('id_jenis', optional($selectedTicket)->id_jenis) == $type->id ? 'selected' : '' }}>{{ ucfirst($type->jenis) }}</option>
                                    @endforeach
                                </select>
                                @error('id_jenis')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-8 mb-3 d-flex align-items-center justify-content-end gap-2">
                                <button type="submit" class="btn bg-gradient-fuchsia">+ ENTER VEHICLE</button>
                                <button type="button" id="exitVehicleButton" class="btn btn-outline-dark" disabled>+ EXIT VEHICLE</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .transaction-input-card .form-control {
            border: 1px solid #eb4c82;
        }
        .transaction-input-card .form-label {
            color: #6f42c1;
            font-weight: 600;
        }
        .ticket-card:hover {
            background: #f8f9ff;
            border-color: #635bff;
        }
        .ticket-card.active,
        .ticket-card.border-primary {
            background: #ebefff;
            border-color: #635bff !important;
        }
        .location-card {
            border-radius: 24px;
            min-height: 240px;
        }
        .location-card .badge {
            font-size: 0.85rem;
        }
        .btn-group .btn {
            min-width: 110px;
        }
        .btn-group .btn.btn-dark {
            background: #1b254b;
            border-color: #1b254b;
        }
        .btn-group .btn.btn-outline-secondary {
            color: #1b254b;
            border-color: #ced4da;
        }
    </style>
@endpush

@push('scripts')
    @if(session('success'))
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                var successModal = new bootstrap.Modal(document.getElementById('successModal'));
                successModal.show();
            });
        </script>
    @endif

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var ticketCards = document.querySelectorAll('.ticket-card');
            var exitButton = document.getElementById('exitVehicleButton');
            var exitUpperButton = document.getElementById('exitButton');
            var exitForm = document.getElementById('exit-form');
            var ticketNumber = document.getElementById('ticketNumber');
            var plateNumber = document.getElementById('plateNumber');
            var locationSelect = document.getElementById('locationSelect');
            var typeSelect = document.getElementById('typeSelect');
            var exitNoPolisi = document.getElementById('exit_no_polisi');
            var selectedCard = null;

            function selectTicket(card) {
                ticketCards.forEach(function (item) {
                    item.classList.remove('border-primary');
                });

                card.classList.add('border-primary');
                selectedCard = card;

                var id = card.dataset.id;
                var noTiket = card.dataset.noTiket;
                var noPolisi = card.dataset.noPolisi;
                var locationId = card.dataset.locationId;
                var typeId = card.dataset.typeId;

                ticketNumber.value = noTiket;
                plateNumber.value = noPolisi;
                locationSelect.value = locationId;
                typeSelect.value = typeId;
                exitForm.action = '/transactions/' + id + '/exit';
                exitNoPolisi.value = noPolisi;
                exitButton.disabled = false;
                exitUpperButton.disabled = false;
                exitVehicleButton.disabled = false;
            }

            ticketCards.forEach(function (card) {
                card.addEventListener('click', function () {
                    selectTicket(card);
                });
            });

            if (@json(optional($selectedTicket)->id)) {
                var selectedTicketId = @json(optional($selectedTicket)->id);
                var defaultCard = Array.from(ticketCards).find(function (card) {
                    return card.dataset.id === String(selectedTicketId);
                });

                if (defaultCard) {
                    selectTicket(defaultCard);
                }
            }

            function updateServerClock() {
                var serverTimeString = @json($serverTime->format('Y-m-d H:i:s'));
                var parts = serverTimeString.split(/[- :]/);
                var serverTime = new Date(parts[0], parts[1] - 1, parts[2], parts[3], parts[4], parts[5]);

                function refreshClock() {
                    serverTime.setSeconds(serverTime.getSeconds() + 1);
                    var days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
                    document.getElementById('transactionDay').textContent = days[serverTime.getDay()];
                    document.getElementById('transactionDate').textContent = serverTime.toLocaleDateString('en-GB', {
                        day: '2-digit', month: 'long', year: 'numeric'
                    });
                    document.getElementById('transactionTime').textContent = serverTime.toLocaleTimeString('en-GB', {
                        hour12: false,
                        hour: '2-digit',
                        minute: '2-digit',
                        second: '2-digit'
                    });
                }

                refreshClock();
                setInterval(refreshClock, 1000);
            }

            updateServerClock();

            if (exitUpperButton) {
                exitUpperButton.addEventListener('click', function () {
                    if (selectedCard) {
                        exitForm.submit();
                    }
                });
            }

            if (exitButton) {
                exitButton.addEventListener('click', function () {
                    if (selectedCard) {
                        exitForm.submit();
                    }
                });
            }
        });
    </script>
@endpush
